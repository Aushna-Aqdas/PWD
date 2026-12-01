<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skill Development Center for PWD — Events</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/devextreme@21.2.6/dist/css/dx.light.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

    <style>
        :root {
            --teal:       #154347;
            --teal-dark:  #0d2c2f;
            --teal-hover: #1e5f65;
            --gold:       #c49a2a;
            --gold-lt:    #e8c46a;
            --cream:      #f7f4ef;
        }

        * { box-sizing: border-box; }

        body {
            background: var(--cream);
            font-family: 'DM Sans', system-ui, sans-serif;
            color: #2d3748;
            min-height: 100vh;
        }

        /* ════════════════════════════════
           HERO HEADER
        ════════════════════════════════ */
        .pwd-hero {
            background: linear-gradient(135deg, var(--teal-dark) 0%, var(--teal) 55%, #1e6068 100%);
            position: relative;
            overflow: hidden;
            margin-bottom: 2.8rem;
        }

        /* dot-grid overlay */
        .pwd-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image:
                repeating-linear-gradient(0deg,   transparent, transparent 39px, rgba(255,255,255,0.03) 40px),
                repeating-linear-gradient(90deg,  transparent, transparent 39px, rgba(255,255,255,0.03) 40px);
            pointer-events: none;
        }

        /* animated shimmer bar at bottom */
        /* .hero-shimmer {
            position: absolute;
            bottom: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--gold), #c0293e, var(--teal-hover), var(--gold));
            background-size: 200%;
            animation: shimmer 4s linear infinite;
        } */
        @keyframes shimmer {
            from { background-position: 0% center; }
            to   { background-position: 200% center; }
        }

        /* inner layout */
        .pwd-hero-inner {
            position: relative;
            z-index: 2;
            max-width: 1100px;
            margin: 0 auto;
            padding: 28px 22px 32px;
            display: flex;
            align-items: center;
            gap: 30px;
        }

        /* emblem box */
        .hero-emblem {
            flex-shrink: 0;
            width: 86px; height: 86px;
            border-radius: 20px;
            background: rgba(255,255,255,0.07);
            border: 1.5px solid rgba(196,154,42,0.32);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 28px rgba(0,0,0,0.22), inset 0 1px 0 rgba(255,255,255,0.07);
            animation: fadeDown 0.65s cubic-bezier(.4,0,.2,1) both;
        }
        @keyframes fadeDown {
            from { opacity: 0; transform: translateY(-16px); }
            to   { opacity: 1; transform: none; }
        }

        /* text block */
        .hero-text {
            animation: fadeUp 0.65s 0.1s cubic-bezier(.4,0,.2,1) both;
        }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(16px); }
            to   { opacity: 1; transform: none; }
        }

        /* pill badge */
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: rgba(196,154,42,0.13);
            border: 1px solid rgba(196,154,42,0.3);
            border-radius: 100px;
            padding: 3px 14px;
            font-size: 0.68rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--gold-lt);
            font-weight: 600;
            margin-bottom: 14px;
        }
        .hero-badge-dot {
            width: 5px; height: 5px;
            border-radius: 50%;
            background: var(--gold);
            animation: blink 2s ease-in-out infinite;
        }
        @keyframes blink { 0%,100%{opacity:1;} 50%{opacity:0.35;} }

        /* main heading */
        .hero-h1 {
            font-family: 'Cormorant Garamond', serif;
            font-size: clamp(1.6rem, 3.8vw, 2.55rem);
            color: #ffffff;
            line-height: 1.18;
            font-weight: 700;
            letter-spacing: -0.01em;
            margin: 0 0 10px;
        }
        .hero-h1 em {
            font-style: normal;
            color: var(--gold-lt);
            position: relative;
        }
        .hero-h1 em::after {
            content: '';
            position: absolute;
            bottom: 2px; left: 0; right: 0;
            height: 2px;
            background: var(--gold);
            opacity: 0.45;
            border-radius: 2px;
        }

        /* sub line */
        .hero-sub {
            font-size: 0.85rem;
            color: rgba(255,255,255,0.44);
            letter-spacing: 0.025em;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }
        .hero-sub-sep {
            width: 1px; height: 12px;
            background: rgba(255,255,255,0.18);
        }

        /* ════════════════════════════════
           FORM CARDS
        ════════════════════════════════ */
        .container        { max-width: 1100px; }
        .card             { border: none; border-radius: 14px; box-shadow: 0 6px 24px rgba(0,0,0,0.07); overflow: hidden; margin-bottom: 2.5rem; background: white; }
        .card-header      { background: var(--teal); color: white; font-size: 1.05rem; font-weight: 600; padding: 1.1rem 1.75rem; border-bottom: none; letter-spacing: 0.02em; display: flex; align-items: center; gap: 10px; }
        .card-header-icon { width: 28px; height: 28px; background: rgba(255,255,255,0.12); border-radius: 7px; display: flex; align-items: center; justify-content: center; }
        .section-body     { padding: 1.75rem; }

        .form-label       { font-weight: 600; color: #4a5568; margin-bottom: 0.5rem; font-size: 0.88rem; }
        .form-control, .form-select { border-radius: 8px; border: 1px solid #e2e8f0; padding: 0.65rem 1rem; transition: border-color 0.2s, box-shadow 0.2s; font-size: 0.9rem; }
        .form-control:focus, .form-select:focus { border-color: var(--teal); box-shadow: 0 0 0 0.18rem rgba(21,67,71,0.13); outline: none; }
        textarea.form-control { min-height: 95px; }

        .btn-save {
            background: linear-gradient(135deg, var(--teal) 0%, var(--teal-hover) 100%);
            border: none; color: white;
            padding: 0.68rem 1.9rem;
            border-radius: 9px;
            font-weight: 600;
            font-size: 0.88rem;
            letter-spacing: 0.03em;
            transition: all 0.22s;
            box-shadow: 0 4px 14px rgba(21,67,71,0.25);
            display: inline-flex; align-items: center; gap: 8px;
        }
        .btn-save:hover { transform: translateY(-2px); box-shadow: 0 8px 22px rgba(21,67,71,0.32); color: white; }

        .alert-success  { border-radius: 9px; background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }

        hr { border-top: 2px solid #edf2f7; margin: 2.5rem 0; }

        /* ── DevExtreme grid tweaks ── */
        #eventsGrid { border-radius: 10px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.06); }
        .dx-datagrid-headers .dx-header-row > td { background: var(--teal) !important; color: white !important; font-weight: 600 !important; border: none !important; }
        .dx-datagrid-rowsview .dx-row { transition: background-color 0.15s; }
        .dx-datagrid-rowsview .dx-row:hover { background: rgba(21,67,71,0.04) !important; }
        .dx-datagrid .dx-row > td { border-bottom: 1px solid #edf2f7; vertical-align: middle; }

        ul { margin: 0; padding-left: 1.4rem; }
        ul li { margin-bottom: 0.35rem; color: #4b5563; font-size: 0.94rem; }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            .pwd-hero-inner { flex-direction: column; gap: 18px; padding: 32px 18px 36px; }
            .hero-emblem    { width: 68px; height: 68px; border-radius: 15px; }
            .section-body   { padding: 1.2rem; }
        }
    </style>
</head>
<body>

{{-- ══════════════════════════════════════
     BEAUTIFUL HERO HEADER
══════════════════════════════════════ --}}
<div class="pwd-hero">
    <div class="hero-ring-1"></div>
    <div class="hero-ring-2"></div>
    <div class="hero-ring-3"></div>
    <div class="hero-shimmer"></div>

    <div class="pwd-hero-inner">

        {{-- Emblem Icon --}}
        <div class="hero-emblem">
            <svg width="46" height="46" viewBox="0 0 46 46" fill="none" xmlns="http://www.w3.org/2000/svg">
                {{-- Calendar base --}}
                <rect x="4" y="10" width="28" height="27" rx="3.5" fill="rgba(196,154,42,0.18)" stroke="rgba(196,154,42,0.5)" stroke-width="1.6"/>
                {{-- Calendar header --}}
                <rect x="4" y="10" width="28" height="9" rx="3.5" fill="rgba(196,154,42,0.35)"/>
                {{-- Date hooks --}}
                <line x1="12" y1="6" x2="12" y2="13" stroke="rgba(196,154,42,0.85)" stroke-width="2.2" stroke-linecap="round"/>
                <line x1="24" y1="6" x2="24" y2="13" stroke="rgba(196,154,42,0.85)" stroke-width="2.2" stroke-linecap="round"/>
                {{-- Calendar dots --}}
                <rect x="9"  y="23" width="5" height="5" rx="1.2" fill="rgba(255,255,255,0.85)"/>
                <rect x="17" y="23" width="5" height="5" rx="1.2" fill="rgba(255,255,255,0.85)"/>
                <rect x="9"  y="31" width="5" height="5" rx="1.2" fill="rgba(255,255,255,0.55)"/>
                <rect x="17" y="31" width="5" height="5" rx="1.2" fill="rgba(255,255,255,0.55)"/>
                {{-- Teacher figure --}}
                <circle cx="37" cy="16" r="5" fill="rgba(192,41,62,0.9)"/>
                <line x1="37" y1="21" x2="37" y2="30" stroke="rgba(192,41,62,0.8)" stroke-width="2.2"/>
                <line x1="37" y1="24" x2="33" y2="27" stroke="rgba(192,41,62,0.7)" stroke-width="1.8"/>
                <line x1="37" y1="24" x2="41" y2="27" stroke="rgba(192,41,62,0.7)" stroke-width="1.8"/>
                <line x1="33.5" y1="30" x2="40.5" y2="30" stroke="rgba(192,41,62,0.8)" stroke-width="2.2"/>
            </svg>
        </div>

        {{-- Text --}}
        <div class="hero-text">

            <h1 class="hero-h1">
                Skill Development Center For <em>(PWD)</em> — Event Form
            </h1>
        </div>

    </div>
</div>
{{-- ══ END HERO ══ --}}


<div class="container mb-5">

    {{-- ── Add Event Card ── --}}
    <div class="card">
        <div class="card-header">
            <div class="card-header-icon">
                <svg width="15" height="15" viewBox="0 0 15 15" fill="none">
                    <path d="M7.5 1v13M1 7.5h13" stroke="white" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </div>
            Add Event
        </div>
        <div class="section-body">

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form action="{{ route('nasheman.storeEvent') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Event Name</label>
                        <input type="text" name="event_name" class="form-control" placeholder="Enter Event Name" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Event Date</label>
                        <input type="date" name="event_date" class="form-control" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Remarks</label>
                        <textarea name="remarks" class="form-control" rows="2" placeholder="Optional Remarks"></textarea>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Participants</label>
                        <select name="participants[]" id="participantsSelect" multiple class="form-select">
                            @foreach($beneficiaries as $b)
                                <option value="{{ $b->id }}">
                                    {{ $b->firstname }} {{ $b->lastname }} — {{ $b->cnic }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 pt-1">
                        <button type="submit" class="btn-save">
                            <svg width="14" height="14" viewBox="0 0 14 14" fill="none">
                                <path d="M2 7l3.5 3.5L12 3" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Save Event
                        </button>
                    </div>
                </div>
            </form>

        </div>
    </div>

    <hr>

    {{-- ── Participants Grid ── --}}
    <div class="card">
        <div class="card-header">
            <div class="card-header-icon">
                <svg width="15" height="15" viewBox="0 0 15 15" fill="none">
                    <circle cx="5" cy="5" r="2.5" stroke="white" stroke-width="1.6"/>
                    <path d="M1 13c0-3 2-4 4-4s4 1 4 4" stroke="white" stroke-width="1.6" stroke-linecap="round"/>
                    <circle cx="11" cy="5" r="2" stroke="white" stroke-width="1.4"/>
                    <path d="M11 9c1.5 0 3 0.8 3 3" stroke="white" stroke-width="1.4" stroke-linecap="round"/>
                </svg>
            </div>
            All Participants
        </div>
        <div class="section-body">

            <div class="mb-4">
                <label class="form-label">Filter by Date</label>
                <input type="date" id="filterDate" class="form-control" style="max-width: 240px;">
            </div>

            <div id="eventsGrid"></div>

        </div>
    </div>

</div>{{-- end container --}}


<script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/devextreme@21.2.6/dist/js/dx.all.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(function(){

    $('#participantsSelect').select2({
        placeholder: "Select Participants",
        allowClear: true,
        width: '100%',
        closeOnSelect: false
    });

    function loadGrid(dateFilter = null){
        $.ajax({
            url: "{{ route('nasheman.eventslist') }}",
            data: { date: dateFilter },
            success: function(res){
                const data = res.map(p => ({
                    id: p.id,
                    name: p.name,
                    cnic: p.cnic,
                    events: p.events
                }));

                $("#eventsGrid").dxDataGrid({
                    dataSource: data,
                    columns: [
                        { caption: "Student",   dataField: "name" },
                        { caption: "CNIC",      dataField: "cnic" },
                        { caption: "Participated Events", cellTemplate: function(container, options){
                            const list = $("<ul>");
                            options.data.events.forEach(e => list.append("<li>" + e + "</li>"));
                            $(container).append(list);
                        }}
                    ],
                    paging:               { pageSize: 10 },
                    searchPanel:          { visible: true },
                    rowAlternationEnabled: true,
                    showBorders:          true
                });
            }
        });
    }

    loadGrid();

    $("#filterDate").on("change", function(){
        loadGrid($(this).val());
    });

});
</script>

</body>
</html>