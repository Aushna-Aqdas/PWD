@extends('layouts.app')

@section('content')

<style>
    .vsd-page-bg {
        background: #c8d4f9;
        min-height: 100vh;
        padding: 20px 10px;
    }

    .vsd-container {
        border: 1px solid #000;
        box-shadow: 0 0 8px rgba(0,0,0,0.4);
        border-radius: 10px;
        background: #ffffffa0;
        padding: 30px 25px;
        max-width: 1300px;
        margin: 0 auto 20px auto;
    }

    .vsd-heading {
        border: 1px solid #000;
        background: #f5f5f5;
        padding: 11px 20px;
        border-radius: 8px;
        font-weight: 800;
        text-align: center;
        font-size: 17px;
        box-shadow: 0 3px 8px rgba(0,0,0,0.25);
        text-transform: uppercase;
        max-width: 750px;
        margin: 0 auto 20px auto;
    }

    /* ── Summary cards ── */
    .vsd-summary {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        justify-content: center;
        margin-bottom: 20px;
    }

    .vsd-sum-card {
        background: #fff;
        border: 1px solid #ddd;
        border-radius: 8px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.12);
        padding: 10px 24px;
        text-align: center;
        min-width: 145px;
    }

    .vsd-sum-card .val { font-size: 22px; font-weight: 800; }

    .vsd-sum-card .lbl {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        color: #666;
        margin-top: 2px;
    }

    /* ── Toolbar ── */
    .vsd-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 12px;
    }

    .vsd-toolbar-right {
        display: flex;
        align-items: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .vsd-showing {
        font-size: 13px;
        font-weight: 700;
        color: #333;
        white-space: nowrap;
    }

    /* Inputs (Bootstrap ke baghair) */
    .vsd-input {
        display: block;
        width: 100%;
        padding: 7px 10px;
        font-size: 13px;
        color: #222;
        background: #fff;
        border: 1px solid #aab;
        border-radius: 6px;
        outline: none;
        box-sizing: border-box;
    }

    .vsd-input:focus {
        border-color: #3498db;
        box-shadow: 0 0 0 2px rgba(52,152,219,0.25);
    }

    .vsd-toolbar .vsd-input { width: 300px; max-width: 100%; }

    /* ── Table ── */
    .vsd-table-wrap { overflow-x: auto; border-radius: 6px; }

    .vsd-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 12.5px;
    }

    .vsd-table thead th {
        background: #343a40;
        color: #fff;
        padding: 9px 10px;
        text-align: center;
        white-space: nowrap;
        position: sticky;
        top: 0;
        z-index: 2;
    }

    .vsd-table tbody td {
        padding: 7px 10px;
        border: 1px solid #e3e3e3;
        vertical-align: middle;
    }

    .vsd-table tbody tr:nth-child(even) { background: #f9f9f9; }
    .vsd-table tbody tr:hover           { background: #eaf2ff; }

    .vsd-district-row td {
        background: #e2e8f5;
        font-weight: 800;
        font-size: 12px;
        color: #2c3e50;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        padding: 5px 10px;
    }

    .vsd-badge {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 12px;
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* ── Buttons ── */
    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #343a40;
        color: #fff;
        border: none;
        border-radius: 6px;
        padding: 7px 16px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        text-decoration: none;
        margin-bottom: 18px;
    }

    .back-btn:hover { background: #23272b; color: #fff; text-decoration: none; }

    .download-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #1e7e34;
        color: #fff;
        border: none;
        border-radius: 6px;
        padding: 7px 16px;
        font-size: 13px;
        font-weight: 600;
        cursor: pointer;
        white-space: nowrap;
        transition: background .15s;
    }

    .download-btn:hover { background: #17652b; color: #fff; }
    .download-btn:disabled { opacity: .6; cursor: not-allowed; }

    .vsd-btn {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        border: none;
        border-radius: 6px;
        padding: 6px 14px;
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
        color: #fff;
        white-space: nowrap;
    }

    .vsd-btn-primary   { background: #0d6efd; }
    .vsd-btn-primary:hover { background: #0b5ed7; }
    .vsd-btn-success   { background: #1e7e34; }
    .vsd-btn-success:hover { background: #17652b; }
    .vsd-btn-secondary { background: #6c757d; }
    .vsd-btn-secondary:hover { background: #5a6268; }
    .vsd-btn:disabled  { opacity: .5; cursor: not-allowed; }

    /* ── Edit modal (self-contained) ── */
    .vsd-modal {
        display: none;
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0,0,0,0.55);
        z-index: 99999;
        align-items: center;
        justify-content: center;
        padding: 15px;
    }

    .vsd-modal.open { display: flex; }

    .vsd-modal-box {
        background: #fff;
        border-radius: 10px;
        width: 100%;
        max-width: 520px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.4);
        overflow: visible;
    }

    .vsd-modal-head {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 14px 18px;
        border-bottom: 1px solid #e3e3e3;
        font-size: 16px;
        font-weight: 800;
    }

    .vsd-modal-x {
        background: none;
        border: none;
        font-size: 24px;
        line-height: 1;
        cursor: pointer;
        color: #555;
    }

    .vsd-modal-body { padding: 16px 18px; font-size: 13.5px; }
    .vsd-modal-body p { margin: 0 0 6px 0; }

    .vsd-modal-foot {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        padding: 12px 18px;
        border-top: 1px solid #e3e3e3;
    }

    .vsd-search-wrap { position: relative; margin-top: 4px; }

    #schoolResults {
        position: absolute;
        top: 100%;
        left: 0;
        right: 0;
        z-index: 5;
        max-height: 220px;
        overflow-y: auto;
        background: #fff;
        border: 1px solid #ccd;
        border-radius: 6px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        display: none;
    }

    #schoolResults.show { display: block; }

    .vsd-search-wrap .vsd-input { padding-right: 28px; }

    .vsd-caret {
        position: absolute;
        right: 10px;
        top: 8px;
        font-size: 14px;
        color: #666;
        pointer-events: none;
    }

    #schoolResults a,
    #schoolResults .vsd-res-msg {
        display: block;
        padding: 7px 10px;
        font-size: 13px;
        color: #222;
        text-decoration: none;
        border-bottom: 1px solid #eee;
    }

    #schoolResults a:hover { background: #eaf2ff; }

    #schoolResults a {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
    }

    .vsd-res-name { font-weight: 600; }

    .vsd-res-emis {
        background: #e8eefc;
        color: #2c3e50;
        border-radius: 10px;
        padding: 1px 9px;
        font-size: 11.5px;
        font-weight: 700;
        white-space: nowrap;
    }
    #schoolResults .vsd-res-msg { color: #888; }

    #selectedBox {
        display: none;
        margin-top: 12px;
        padding: 8px 12px;
        background: #d4edda;
        border: 1px solid #b6dfc0;
        border-radius: 6px;
        color: #155724;
    }

    #editError { color: #c0392b; font-size: 12.5px; margin-top: 8px; min-height: 16px; }

    @media (max-width: 768px) {
        .vsd-container { padding: 15px 8px; }
        .vsd-heading   { font-size: 14px; }
        .vsd-toolbar   { flex-direction: column; align-items: flex-start; }
        .vsd-toolbar .vsd-input { width: 100%; }
        .vsd-toolbar-right { width: 100%; justify-content: space-between; }
    }
</style>

<div class="vsd-page-bg">
<div class="container-fluid">
<div class="vsd-container">

    {{-- Back Button --}}
    <a href="javascript:history.back()" class="back-btn">
        <i class="fas fa-arrow-left"></i> Back
    </a>

    {{-- Heading --}}
    <div class="vsd-heading">
        <i class="fas {{ $icon }}" style="color:{{ $color }}; margin-right:6px;"></i>
        SPED Verifier — {{ $label }}
    </div>

    {{-- Summary Bar --}}
    @php
        $districtGroups = $rows->groupBy('district');
        $schoolGroups = $rows->groupBy(function ($row) {
            return ($row->emis_code ?: $row->school) . '|' . $row->district;
        });
        $districtCount  = $districtGroups->count();
        $schoolCount    = $rows->unique('school')->count();
        $canEdit        = ($type === 'not_in_my_school');
    @endphp

    <div class="vsd-summary">
        <div class="vsd-sum-card">
            <div class="val" style="color:{{ $color }};">{{ number_format($count) }}</div>
            <div class="lbl">Total Students</div>
        </div>
        <div class="vsd-sum-card">
            <div class="val" style="color:#3498db;">{{ number_format($districtCount) }}</div>
            <div class="lbl">Districts</div>
        </div>
        <div class="vsd-sum-card">
            <div class="val" style="color:#8e44ad;">{{ number_format($schoolCount) }}</div>
            <div class="lbl">Schools</div>
        </div>
    </div>

    {{-- Toolbar --}}
    <div class="vsd-toolbar">
        <input type="text" id="vsdSearch" class="vsd-input"
               placeholder="Search name / CNIC / district / school...">
        <div class="vsd-toolbar-right">
            <span class="vsd-showing">
                Showing: <span id="vsdShowing">{{ number_format($count) }}</span> records
            </span>
            <button type="button" id="vsdExportBtn" class="download-btn">
                <i class="fas fa-file-excel"></i> Download Excel
            </button>
        </div>
    </div>

    {{-- Table --}}
    <div class="vsd-table-wrap">
        <table class="vsd-table" id="vsdTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Student Name</th>
                    <th>CNIC</th>
                    <th>Phone</th>
                    <th>Father / Spouse</th>
                    <th>District</th>
                    <th>Tehsil</th>
                    <th>School</th>
                    <th>EMIS Code</th>
                    <th>Status</th>
                    <th>Verified Date</th>
                    @if($canEdit)
                        <th>Action</th>
                    @endif
                </tr>
            </thead>
            <tbody id="vsdTbody">

                @php $serial = 1; @endphp

                @forelse ($schoolGroups as $group)
                    @php
                        $schoolGroupKey = ($group->first()->emis_code ?: $group->first()->school) . '|' . $group->first()->district;
                    @endphp

                    <tr class="vsd-district-row district-header" data-district="{{ strtolower($schoolGroupKey) }}">
                        <td colspan="{{ $canEdit ? 12 : 11 }}">
                            <i class="fas fa-school" style="margin-right:5px;"></i>
                            {{ $group->first()->school ?: 'N/A' }}
                            <span style="font-weight:600; color:#555; margin-left:5px;">
                                ({{ $group->first()->emis_code ?: 'No EMIS' }} · {{ $group->first()->district }})
                            </span>
                            <span style="font-weight:600; color:#555; margin-left:8px;">
                                ({{ number_format($group->count()) }} records)
                            </span>
                        </td>
                    </tr>

                    @foreach ($group as $row)
                        <tr data-search="{{ strtolower(
                                $row->student_name  . ' ' .
                                $row->cnic          . ' ' .
                                $row->district      . ' ' .
                                $row->tehsil        . ' ' .
                                $row->school        . ' ' .
                                ($row->emis_code ?? '') . ' ' .
                                $row->father_name   . ' ' .
                                ($row->remarks ?? '')
                            ) }}"
                            data-district="{{ strtolower($schoolGroupKey) }}">
                            <td style="text-align:center;" class="row-serial">{{ $serial++ }}</td>
                            <td>{{ $row->student_name  ?: '—' }}</td>
                            <td style="white-space:nowrap;">{{ $row->cnic         ?: '—' }}</td>
                            <td style="white-space:nowrap;">{{ $row->phone        ?: '—' }}</td>
                            <td>{{ $row->father_name   ?: '—' }}</td>
                            <td>{{ $row->district }}</td>
                            <td>{{ $row->tehsil }}</td>
                            <td>{{ $row->school }}</td>
                            <td style="text-align:center; white-space:nowrap;">
                                {{ $row->emis_code ?: '—' }}
                            </td>
                            <td style="text-align:center;">
                                <span class="vsd-badge" style="background:{{ $color }};">
                                    {{ $row->verification_status }}
                                </span>
                            </td>
                            <td style="text-align:center; white-space:nowrap;">
                                {{ $row->verified_date  ?: '—' }}
                            </td>
                            @if($canEdit)
                                <td style="text-align:center; white-space:nowrap;">
                                    <button type="button" class="vsd-btn vsd-btn-primary vsd-edit-btn"
                                            data-id="{{ $row->pwdpinfos_id }}"
                                            data-name="{{ $row->student_name }}"
                                            data-school="{{ $row->school }}"
                                            data-emis="{{ $row->emis_code }}">
                                        <i class="fas fa-exchange-alt"></i> Transfer School
                                    </button>
                                </td>
                            @endif
                        </tr>
                    @endforeach

                @empty
                    <tr>
                        <td colspan="{{ $canEdit ? 12 : 11 }}" style="text-align:center; color:#777; padding:20px;">
                            No records found.
                        </td>
                    </tr>
                @endforelse

            </tbody>
        </table>
    </div>

</div>
</div>
</div>

{{-- Edit School Modal (only for Not in my school) --}}
@if($canEdit)
<div class="vsd-modal" id="vsdEditModal">
    <div class="vsd-modal-box">
        <div class="vsd-modal-head">
            <span>Change School</span>
            <button type="button" class="vsd-modal-x vsd-close" aria-label="Close">&times;</button>
        </div>

        <div class="vsd-modal-body">
            <p><strong>Student:</strong> <span id="editStudentName"></span></p>
            <p style="margin-bottom:14px;">
                <strong>Current School:</strong> <span id="editCurrentSchool"></span>
                (<span id="editCurrentEmis"></span>)
            </p>

            <input type="hidden" id="editPwdId">
            <input type="hidden" id="editEmis">
            <input type="hidden" id="editSchool">

            <label for="schoolSearch"><strong>New School</strong>
                <small style="color:#777;">(naam ya EMIS code likhein)</small></label>
            <div class="vsd-search-wrap">
                <input type="text" id="schoolSearch" class="vsd-input" autocomplete="off"
                       placeholder="Click karke school select karein ya search karein...">
                <span class="vsd-caret">&#9662;</span>
                <div id="schoolResults"></div>
            </div>

            <div id="selectedBox">
                Selected: <strong id="selSchoolTxt"></strong> (<span id="selEmisTxt"></span>)
            </div>
            <div id="editError"></div>
        </div>

        <div class="vsd-modal-foot">
            <button type="button" class="vsd-btn vsd-btn-secondary vsd-close">Cancel</button>
            <button type="button" class="vsd-btn vsd-btn-success" id="editSaveBtn" disabled>
                <i class="fas fa-check"></i> Save &amp; Verify
            </button>
        </div>
    </div>
</div>
@endif

{{-- Scripts yahin hain, taake layout ke @yield('scripts') par depend na karein --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script>
console.log('VSD script loaded');

document.addEventListener('DOMContentLoaded', function () {
    console.log('VSD DOM ready');

    var searchInput = document.getElementById('vsdSearch');
    var showingSpan = document.getElementById('vsdShowing');
    var dataRows    = document.querySelectorAll('#vsdTbody tr[data-search]');
    var headerRows  = document.querySelectorAll('#vsdTbody tr.district-header');
    var exportBtn   = document.getElementById('vsdExportBtn');
    var nf          = function (v) { return new Intl.NumberFormat().format(v); };

    // ── Table search ──
    searchInput.addEventListener('input', function () {
        var q = this.value.toLowerCase().trim();
        var visible = 0;
        var serial  = 1;

        dataRows.forEach(function (row) {
            var match = !q || row.getAttribute('data-search').indexOf(q) !== -1;
            row.style.display = match ? '' : 'none';
            if (match) {
                row.querySelector('.row-serial').textContent = serial++;
                visible++;
            }
        });

        headerRows.forEach(function (header) {
            var dist = header.getAttribute('data-district');
            var hasVisible = Array.prototype.some.call(dataRows, function (r) {
                return r.getAttribute('data-district') === dist && r.style.display !== 'none';
            });
            header.style.display = hasVisible ? '' : 'none';
        });

        showingSpan.textContent = nf(visible);
    });

    // ── Excel Export ──
    exportBtn.addEventListener('click', function () {
        var header = [
            '#', 'Student Name', 'CNIC', 'Phone', 'Father / Spouse',
            'District', 'Tehsil', 'School', 'EMIS Code', 'Status', 'Verified Date'
        ];

        var data = [header];
        var serial = 1;

        dataRows.forEach(function (row) {
            if (row.style.display === 'none') return;
            var cells = row.querySelectorAll('td');
            data.push([
                serial++,
                cells[1].innerText.trim(),
                cells[2].innerText.trim(),
                cells[3].innerText.trim(),
                cells[4].innerText.trim(),
                cells[5].innerText.trim(),
                cells[6].innerText.trim(),
                cells[7].innerText.trim(),
                cells[8].innerText.trim(),
                cells[9].innerText.trim(),
                cells[10].innerText.trim()
            ]);
        });

        if (data.length === 1) {
            alert('No records to export.');
            return;
        }

        exportBtn.disabled = true;
        var originalHtml = exportBtn.innerHTML;
        exportBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Exporting...';

        try {
            var wb = XLSX.utils.book_new();
            var ws = XLSX.utils.aoa_to_sheet(data);
            ws['!cols'] = [
                { wch: 5 }, { wch: 28 }, { wch: 18 }, { wch: 15 }, { wch: 25 },
                { wch: 18 }, { wch: 18 }, { wch: 28 }, { wch: 14 }, { wch: 16 }, { wch: 16 }
            ];
            XLSX.utils.book_append_sheet(wb, ws, 'SPED Verifier');

            var d  = new Date();
            var ds = d.getFullYear() + '-' + String(d.getMonth() + 1).padStart(2, '0') + '-' + String(d.getDate()).padStart(2, '0');
            var safeLabel = '{{ str_replace(" ", "_", $label) }}';
            XLSX.writeFile(wb, 'SPED_Verifier_' + safeLabel + '_' + ds + '.xlsx');
        } finally {
            exportBtn.disabled = false;
            exportBtn.innerHTML = originalHtml;
        }
    });

    @if($canEdit)
    // ── Edit School (Bootstrap ke baghair) ──
    var modalEl    = document.getElementById('vsdEditModal');
    var searchBox  = document.getElementById('schoolSearch');
    var resultsBox = document.getElementById('schoolResults');
    var saveBtn    = document.getElementById('editSaveBtn');
    var errBox     = document.getElementById('editError');
    var selBox     = document.getElementById('selectedBox');
    var timer      = null;

    console.log('VSD edit buttons:', document.querySelectorAll('.vsd-edit-btn').length, '| modal found:', !!modalEl);

    function showModal() { modalEl.classList.add('open'); }
    function hideModal() { modalEl.classList.remove('open'); }

    function hideResults() {
        resultsBox.innerHTML = '';
        resultsBox.classList.remove('show');
    }

    function resetSelection() {
        document.getElementById('editEmis').value   = '';
        document.getElementById('editSchool').value = '';
        selBox.style.display = 'none';
        saveBtn.disabled     = true;
        errBox.textContent   = '';
        searchBox.value      = '';
        hideResults();
    }

    document.querySelectorAll('.vsd-close').forEach(function (b) {
        b.addEventListener('click', hideModal);
    });

    // overlay par click ya Escape se band
    modalEl.addEventListener('click', function (e) { if (e.target === modalEl) hideModal(); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') hideModal(); });

    document.querySelectorAll('.vsd-edit-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            resetSelection();
            document.getElementById('editPwdId').value               = this.dataset.id;
            document.getElementById('editStudentName').textContent   = this.dataset.name;
            document.getElementById('editCurrentSchool').textContent = this.dataset.school;
            document.getElementById('editCurrentEmis').textContent   = this.dataset.emis || '-';
            showModal();
            searchBox.focus();
        });
    });

    var reqCounter = 0;

    function loadSchools(q) {
        var myReq = ++reqCounter;

        fetch("{{ route('sped.verifier.schools.search') }}?q=" + encodeURIComponent(q), {
            headers: { 'Accept': 'application/json' }
        })
        .then(function (r) { return r.json(); })
        .then(function (list) {
            if (myReq !== reqCounter) return;   // purana response ignore

            resultsBox.innerHTML = '';
            resultsBox.classList.add('show');

            if (!list.length) {
                resultsBox.innerHTML = '<div class="vsd-res-msg">No school found</div>';
                return;
            }

            list.forEach(function (s) {
                var a = document.createElement('a');
                a.href = '#';

                var nameSpan = document.createElement('span');
                nameSpan.className = 'vsd-res-name';
                nameSpan.textContent = s.school_name;

                var emisSpan = document.createElement('span');
                emisSpan.className = 'vsd-res-emis';
                emisSpan.textContent = 'EMIS: ' + s.emis_code;

                a.appendChild(nameSpan);
                a.appendChild(emisSpan);

                a.addEventListener('click', function (e) {
                    e.preventDefault();
                    document.getElementById('editEmis').value           = s.emis_code;
                    document.getElementById('editSchool').value         = s.id;   // school ki id
                    document.getElementById('selSchoolTxt').textContent = s.school_name;
                    document.getElementById('selEmisTxt').textContent   = s.emis_code;
                    selBox.style.display = 'block';
                    saveBtn.disabled     = false;
                    hideResults();
                    searchBox.value      = s.school_name;
                });

                resultsBox.appendChild(a);
            });
        })
        .catch(function () {
            if (myReq !== reqCounter) return;
            resultsBox.classList.add('show');
            resultsBox.innerHTML = '<div class="vsd-res-msg" style="color:#c0392b;">Schools load nahi hue (route / controller check karein)</div>';
        });
    }

    // Box par click / focus karte hi list khul jaye
    function openList() {
        if (document.getElementById('editSchool').value) return;   // school already select hai
        if (resultsBox.classList.contains('show')) return;
        loadSchools(searchBox.value.trim());
    }

    searchBox.addEventListener('focus', openList);
    searchBox.addEventListener('click', openList);

    // Type karne par filter
    searchBox.addEventListener('input', function () {
        clearTimeout(timer);

        // dobara type karne par purani selection cancel
        document.getElementById('editEmis').value   = '';
        document.getElementById('editSchool').value = '';
        selBox.style.display = 'none';
        saveBtn.disabled     = true;

        var q = this.value.trim();
        timer = setTimeout(function () { loadSchools(q); }, 250);
    });

    // Bahar click karne par list band
    document.addEventListener('click', function (e) {
        if (!e.target.closest('.vsd-search-wrap')) hideResults();
    });

    saveBtn.addEventListener('click', function () {
        saveBtn.disabled   = true;
        errBox.textContent = '';

        fetch(@json($schoolTransferUrl ?? route('sped.verifier.school.update')), {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                pwdpinfos_id: document.getElementById('editPwdId').value,
                school_id:    document.getElementById('editSchool').value
            })
        })
        .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, body: j }; }); })
        .then(function (res) {
            if (res.ok && res.body.success) {
                hideModal();
                alert(res.body.message);
                location.reload();
            } else {
                var msg = res.body.message || 'Kuch masla aa gaya.';
                if (res.body.errors) {
                    msg = Object.keys(res.body.errors).map(function (k) { return res.body.errors[k].join(' '); }).join(' ');
                }
                errBox.textContent = msg;
                saveBtn.disabled = false;
            }
        })
        .catch(function () {
            errBox.textContent = 'Network / server error, dobara try karein.';
            saveBtn.disabled = false;
        });
    });
    @endif

});
</script>

@endsection