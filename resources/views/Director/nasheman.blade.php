<?php
header('X-Frame-Options: ALLOW-FROM https://swbm-mis.punjab.gov.pk/');
header("Content-Security-Policy: frame-ancestors 'self' https://swbm-mis.punjab.gov.pk/;");
?>
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('') }}</h2>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <x-jet-welcome />
                    @section('content')

                    <link rel="preconnect" href="https://fonts.googleapis.com">
                    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
                    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;600;700;800&display=swap" rel="stylesheet">
                    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css">

                    <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
                    <script>
                        window.dataLayer = window.dataLayer || [];
                        function gtag() { dataLayer.push(arguments); }
                        gtag('js', new Date());
                        gtag('config', 'G-MEJMNHHFKH');
                    </script>

                    <script>
                        if (window.self !== window.top) {
                            document.addEventListener("DOMContentLoaded", function() {
                                var nav = document.querySelector("nav");
                                var head = document.querySelector("header");
                                if (nav) nav.style.display = "none";
                                if (head) head.style.display = "none";
                            });
                        }
                        function sendHeight() {
                            setTimeout(() => {
                                window.parent.postMessage({
                                    iframeHeight: document.documentElement.scrollHeight
                                }, "https://swbm-mis.punjab.gov.pk/");
                            }, 100);
                        }
                        window.onload = sendHeight;
                        window.onresize = sendHeight;
                        setInterval(sendHeight, 500);
                    </script>

                    @php
                        $kpis = $kpis ?? [];
                        $male = (int) ($kpis['male'] ?? 0);
                        $female = (int) ($kpis['female'] ?? 0);
                        $enrolled = max(1, (int) ($kpis['enrolled'] ?? 0));
                        $malePct = $male + $female > 0 ? round($male / ($male + $female) * 100, 1) : 0;
                        $femalePct = $male + $female > 0 ? round($female / ($male + $female) * 100, 1) : 0;
                        $boarders = (int) ($kpis['boarders'] ?? 0);
                        $dayScholars = (int) ($kpis['day_scholars'] ?? 0);
                        $resTotal = max(1, $boarders + $dayScholars);
                        $disMax = max(1, max(
                            (int) ($disability['physical'] ?? 0),
                            (int) ($disability['visual'] ?? 0),
                            (int) ($disability['hearing'] ?? 0),
                            (int) ($disability['slow'] ?? 0)
                        ));
                        $courseMax = max(1, (int) optional($courseRows->first())->cnt);
                        $courseColors = ['#2f6fd0', '#1a9b8e', '#7b3fa0', '#e09b2d', '#c62f35', '#146b45', '#17428a', '#d98b00'];
                        $fmt = fn ($n) => number_format((int) $n);
                        $scopeQuery = !empty($isDivisionScope) ? ['scope' => 'division'] : [];
                        $detailUrl = fn (array $params = []) => route('nasheman.details', array_merge($scopeQuery, $params));
                    @endphp

                    <style>
                        .nd {
                            --navy: #1a2b4b;
                            --navy-2: #243656;
                            --ink: #1a2332;
                            --muted: #6b7a8c;
                            --line: #d8dee8;
                            --bg: #f3f5f8;
                            --card: #fff;
                            --soft: #eef2f7;
                            --total: #dce8f6;
                            font: 14.5px/1.45 'Source Sans 3', 'Segoe UI', sans-serif;
                            color: var(--ink);
                            background: var(--bg);
                            padding: 16px;
                            border-radius: 12px;
                            -webkit-font-smoothing: antialiased;
                        }
                        .nd * { box-sizing: border-box; }
                        .nd h1, .nd h2, .nd h3 { margin: 0; line-height: 1.2; }
                        .nd .num { font-variant-numeric: tabular-nums; letter-spacing: -.02em; }

                        .nd-banner {
                            background: var(--navy);
                            color: #fff;
                            border-radius: 8px;
                            padding: 18px 22px;
                            margin-bottom: 18px;
                            display: flex;
                            align-items: flex-start;
                            justify-content: space-between;
                            gap: 12px;
                        }
                        .nd-banner h1 {
                            font-size: 26px;
                            font-weight: 800;
                            letter-spacing: -.02em;
                        }
                        .nd-banner p {
                            margin: 6px 0 0;
                            font-size: 12px;
                            font-weight: 600;
                            letter-spacing: .06em;
                            text-transform: uppercase;
                            color: #c9d4e6;
                        }
                        .nd-banner .logout {
                            border: 1px solid #ffffff55;
                            background: #ffffff22;
                            color: #fff;
                            width: 40px; height: 40px;
                            border-radius: 50%;
                            display: grid; place-items: center;
                            flex: none;
                        }
                        .nd-banner .logout:hover { background: #fff; color: var(--navy); }

                        .nd-sec { margin: 22px 0 10px; }
                        .nd-sec h2 {
                            font-size: 15px;
                            font-weight: 800;
                            letter-spacing: .08em;
                            text-transform: uppercase;
                            color: var(--navy);
                        }

                        .nd-kpis {
                            display: grid;
                            grid-template-columns: repeat(5, minmax(0, 1fr));
                            gap: 12px;
                            margin-bottom: 12px;
                        }
                        .nd-kpi {
                            background: var(--card);
                            border: 1px solid var(--line);
                            border-left: 4px solid var(--c, #2f6fd0);
                            border-radius: 8px;
                            padding: 14px 14px 12px;
                            min-height: 92px;
                            box-shadow: 0 1px 2px #0d1b2a08;
                            display: block;
                            text-decoration: none;
                            color: inherit;
                            transition: transform .15s ease, box-shadow .15s ease, border-color .15s ease;
                        }
                        a.nd-kpi:hover, .nd-kpi-link:hover .nd-kpi, .nd-kpi:hover {
                            transform: translateY(-2px);
                            box-shadow: 0 6px 16px #1a2b4b1a;
                            text-decoration: none;
                            color: inherit;
                        }
                        .nd-kpi-main {
                            display: block;
                            text-decoration: none;
                            color: inherit;
                        }
                        .nd-kpi-main:hover { text-decoration: none; color: inherit; }
                        .nd-sub-link {
                            color: var(--navy);
                            text-decoration: underline;
                            text-underline-offset: 2px;
                            font-weight: 700;
                        }
                        .nd-sub-link:hover { color: #2f6fd0; }
                        .nd-stack a.seg {
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            color: #fff;
                            font-style: normal;
                            font-size: 12px;
                            font-weight: 700;
                            white-space: nowrap;
                            padding: 0 8px;
                            min-width: 0;
                            text-decoration: none;
                            transition: filter .15s ease;
                        }
                        .nd-stack a.seg:hover { filter: brightness(1.08); text-decoration: none; color: #fff; }
                        .nd-hbar a.row {
                            text-decoration: none;
                            color: inherit;
                            padding: 4px 6px;
                            margin: -4px -6px;
                            border-radius: 6px;
                            transition: background .15s ease;
                        }
                        .nd-hbar a.row:hover {
                            background: #f1f5fb;
                            text-decoration: none;
                            color: inherit;
                        }
                        .nd-hbar a.row:hover em { color: #2f6fd0; text-decoration: underline; }
                        .nd-tlink {
                            color: inherit;
                            text-decoration: none;
                            display: inline-block;
                            padding: 2px 6px;
                            border-radius: 4px;
                            transition: background .15s ease, color .15s ease;
                        }
                        .nd-tlink:hover {
                            background: #e4edf9;
                            color: #17428a;
                            text-decoration: underline;
                        }
                        .nd-kpi .lbl {
                            font-size: 11px;
                            font-weight: 700;
                            letter-spacing: .08em;
                            text-transform: uppercase;
                            color: var(--muted);
                        }
                        .nd-kpi .val {
                            display: block;
                            margin-top: 4px;
                            font-size: 30px;
                            font-weight: 800;
                            color: var(--ink);
                            line-height: 1.1;
                        }
                        .nd-kpi .sub {
                            display: block;
                            margin-top: 4px;
                            font-size: 11.5px;
                            color: var(--muted);
                            font-weight: 600;
                        }

                        .nd-grid2 {
                            display: grid;
                            grid-template-columns: 1fr 1fr;
                            gap: 14px;
                            margin-bottom: 8px;
                        }
                        .nd-panel {
                            background: var(--card);
                            border: 1px solid var(--line);
                            border-radius: 10px;
                            padding: 16px 18px;
                            box-shadow: 0 1px 2px #0d1b2a08;
                        }
                        .nd-panel h3 {
                            font-size: 13px;
                            font-weight: 800;
                            letter-spacing: .06em;
                            text-transform: uppercase;
                            color: var(--navy);
                            margin-bottom: 14px;
                        }
                        .nd-panel .block { margin-bottom: 18px; }
                        .nd-panel .block:last-child { margin-bottom: 0; }
                        .nd-panel .block > span {
                            display: block;
                            font-size: 12px;
                            font-weight: 700;
                            color: var(--muted);
                            margin-bottom: 8px;
                            letter-spacing: .04em;
                            text-transform: uppercase;
                        }

                        .nd-stack {
                            display: flex;
                            height: 34px;
                            border-radius: 6px;
                            overflow: hidden;
                            background: var(--soft);
                        }
                        .nd-stack i {
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            color: #fff;
                            font-style: normal;
                            font-size: 12px;
                            font-weight: 700;
                            white-space: nowrap;
                            padding: 0 8px;
                            min-width: 0;
                        }

                        .nd-hbar { display: grid; gap: 12px; }
                        .nd-hbar .row {
                            display: grid;
                            grid-template-columns: 150px 1fr 40px;
                            gap: 10px;
                            align-items: center;
                        }
                        .nd-hbar .row b {
                            font-size: 13px;
                            font-weight: 600;
                            color: var(--ink);
                        }
                        .nd-hbar .track {
                            height: 14px;
                            background: #e8edf3;
                            border-radius: 4px;
                            overflow: hidden;
                        }
                        .nd-hbar .track u {
                            display: block;
                            height: 100%;
                            width: var(--w);
                            background: var(--c);
                            border-radius: 4px;
                        }
                        .nd-hbar .row em {
                            font-style: normal;
                            font-weight: 800;
                            text-align: right;
                            font-variant-numeric: tabular-nums;
                        }

                        .nd-tw {
                            overflow-x: auto;
                            border: 1px solid var(--line);
                            border-radius: 8px;
                            background: #fff;
                        }
                        .nd-table {
                            width: 100%;
                            border-collapse: collapse;
                            font-size: 13px;
                        }
                        .nd-table th, .nd-table td {
                            border-bottom: 1px solid var(--line);
                            padding: 10px 8px;
                            text-align: center;
                            vertical-align: middle;
                        }
                        .nd-table th:first-child,
                        .nd-table td:first-child,
                        .nd-table th:nth-child(2),
                        .nd-table td:nth-child(2) { text-align: left; }
                        .nd-table thead th {
                            background: var(--navy);
                            color: #fff;
                            font-weight: 700;
                            font-size: 11.5px;
                            letter-spacing: .02em;
                            white-space: nowrap;
                            border-bottom: 0;
                        }
                        .nd-table tbody tr:nth-child(even) td { background: #f7f9fc; }
                        .nd-table tbody tr.total td {
                            background: var(--total);
                            font-weight: 800;
                            color: var(--navy);
                            border-bottom: 0;
                        }
                        .nd-table td.nm { font-weight: 600; }

                        .nd-course .row {
                            grid-template-columns: 220px 1fr 44px;
                        }

                        .nd-foot {
                            margin-top: 14px;
                            font-size: 12px;
                            color: var(--muted);
                        }

                        @media (max-width: 1100px) {
                            .nd-kpis { grid-template-columns: repeat(3, minmax(0, 1fr)); }
                            .nd-grid2 { grid-template-columns: 1fr; }
                        }
                        @media (max-width: 700px) {
                            .nd { padding: 10px; }
                            .nd-banner h1 { font-size: 20px; }
                            .nd-kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); }
                            .nd-hbar .row,
                            .nd-course .row { grid-template-columns: 1fr 48px; }
                            .nd-hbar .row b { grid-column: 1 / -1; }
                            .nd-hbar .track { grid-column: 1; }
                        }
                    </style>

                    <div class="nd" id="nd">

                        {{-- ========== PAGE 2 style: Province snapshot ========== --}}
                        <section class="nd-banner" aria-label="Nasheman dashboard">
                            <div>
                                <h1>Nasheman Daily Operational Dashboard</h1>
                                <p>Province-wide disability inclusion, skills training &amp; rehabilitation snapshot</p>
                            </div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="logout" title="Logout" aria-label="Logout">
                                    <i class="fa fa-sign-out" aria-hidden="true"></i>
                                </button>
                            </form>
                        </section>

                        <div class="nd-kpis" aria-label="Key performance indicators">
                            <a href="{{ $detailUrl(['metric' => 'capacity']) }}" target="_blank" class="nd-kpi" style="--c:#2f6fd0">
                                <span class="lbl">Total Capacity</span>
                                <span class="val num">{{ $fmt($kpis['capacity'] ?? 0) }}</span>
                                <span class="sub">Boarders + day scholars</span>
                            </a>
                            <div class="nd-kpi" style="--c:#1e8e3e">
                                <a href="{{ $detailUrl(['metric' => 'enrolled']) }}" target="_blank" class="nd-kpi-main">
                                    <span class="lbl">Currently Enrolled</span>
                                    <span class="val num">{{ $fmt($kpis['enrolled'] ?? 0) }}</span>
                                </a>
                                <span class="sub">
                                    <a href="{{ $detailUrl(['metric' => 'male']) }}" target="_blank" class="nd-sub-link">Male: {{ $fmt($male) }}</a>
                                    |
                                    <a href="{{ $detailUrl(['metric' => 'female']) }}" target="_blank" class="nd-sub-link">Female: {{ $fmt($female) }}</a>
                                </span>
                            </div>
                            <a href="{{ $detailUrl(['metric' => 'boarders']) }}" target="_blank" class="nd-kpi" style="--c:#7b3fa0">
                                <span class="lbl">Boarders</span>
                                <span class="val num">{{ $fmt($boarders) }}</span>
                                <span class="sub">Residential trainees</span>
                            </a>
                            <a href="{{ $detailUrl(['metric' => 'day_scholars']) }}" target="_blank" class="nd-kpi" style="--c:#3b82c4">
                                <span class="lbl">Day Scholars</span>
                                <span class="val num">{{ $fmt($dayScholars) }}</span>
                                <span class="sub">Non-residential trainees</span>
                            </a>
                            <a href="{{ $detailUrl(['metric' => 'admissions']) }}" target="_blank" class="nd-kpi" style="--c:#17428a">
                                <span class="lbl">New Admissions</span>
                                <span class="val num">{{ $fmt($kpis['admissions'] ?? 0) }}</span>
                                <span class="sub">{{ $periodLabel }}</span>
                            </a>
                            <a href="{{ $detailUrl(['metric' => 'passed_out']) }}" target="_blank" class="nd-kpi" style="--c:#1e8e3e">
                                <span class="lbl">Passed Out</span>
                                <span class="val num">{{ $fmt($kpis['passed_out'] ?? 0) }}</span>
                                <span class="sub">{{ $periodLabel }}</span>
                            </a>
                            <a href="{{ $detailUrl(['metric' => 'job_placements']) }}" target="_blank" class="nd-kpi" style="--c:#7b3fa0">
                                <span class="lbl">Job Placements</span>
                                <span class="val num">{{ $fmt($kpis['job_placements'] ?? 0) }}</span>
                                <span class="sub">Confirmed placements</span>
                            </a>
                            <a href="{{ $detailUrl(['metric' => 'counselling']) }}" target="_blank" class="nd-kpi" style="--c:#c45a7a">
                                <span class="lbl">Counselling Sessions</span>
                                <span class="val num">{{ $fmt($kpis['counselling'] ?? 0) }}</span>
                                <span class="sub">{{ $periodLabel }}</span>
                            </a>
                            <a href="{{ $detailUrl(['metric' => 'certificates']) }}" target="_blank" class="nd-kpi" style="--c:#1a9b8e">
                                <span class="lbl">Certificates Issued</span>
                                <span class="val num">{{ $fmt($kpis['certificates'] ?? 0) }}</span>
                                <span class="sub">{{ $periodLabel }}</span>
                            </a>
                            <a href="{{ $detailUrl(['metric' => 'stipend']) }}" target="_blank" class="nd-kpi" style="--c:#e09b2d">
                                <span class="lbl">Stipend Recipients</span>
                                <span class="val num">{{ $fmt($kpis['stipend'] ?? 0) }}</span>
                                <span class="sub">Boarders + day scholars</span>
                            </a>
                        </div>

                        <div class="nd-sec"><h2>Enrolment &amp; Disability Category</h2></div>
                        <div class="nd-grid2">
                            <div class="nd-panel">
                                <div class="block">
                                    <span>Gender-wise enrolment</span>
                                    <div class="nd-stack" role="img" aria-label="Male {{ $male }} Female {{ $female }}">
                                        @if($male + $female > 0)
                                            @if($male > 0)<a href="{{ $detailUrl(['metric' => 'male']) }}" target="_blank" class="seg" style="width:{{ $malePct }}%;background:#2f6fd0">Male {{ $fmt($male) }} ({{ $malePct }}%)</a>@endif
                                            @if($female > 0)<a href="{{ $detailUrl(['metric' => 'female']) }}" target="_blank" class="seg" style="width:{{ $femalePct }}%;background:#e07a9a">Female {{ $fmt($female) }} ({{ $femalePct }}%)</a>@endif
                                        @else
                                            <a href="{{ $detailUrl(['metric' => 'enrolled']) }}" target="_blank" style="display:flex;align-items:center;padding:0 12px;font-size:12px;font-weight:600;color:#6b7a8c;text-decoration:none;width:100%;">Male: 0 | Female: 0</a>
                                        @endif
                                    </div>
                                </div>
                                <div class="block">
                                    <span>Residential status</span>
                                    <div class="nd-stack" role="img" aria-label="Boarders {{ $boarders }} Day Scholars {{ $dayScholars }}">
                                        @if($boarders + $dayScholars > 0)
                                            @if($boarders > 0)<a href="{{ $detailUrl(['metric' => 'boarders']) }}" target="_blank" class="seg" style="width:{{ round($boarders / $resTotal * 100, 1) }}%;background:#1e8e3e">Boarders {{ $fmt($boarders) }}</a>@endif
                                            @if($dayScholars > 0)<a href="{{ $detailUrl(['metric' => 'day_scholars']) }}" target="_blank" class="seg" style="width:{{ round($dayScholars / $resTotal * 100, 1) }}%;background:#e09b2d">Day Scholars {{ $fmt($dayScholars) }}</a>@endif
                                        @else
                                            <a href="{{ $detailUrl(['metric' => 'enrolled']) }}" target="_blank" style="display:flex;align-items:center;padding:0 12px;font-size:12px;font-weight:600;color:#6b7a8c;text-decoration:none;width:100%;">Boarders: 0 | Day Scholars: 0</a>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <div class="nd-panel">
                                <h3>Disability category — enrolled trainees</h3>
                                <div class="nd-hbar">
                                    <a href="{{ $detailUrl(['metric' => 'disability', 'category' => 'physical']) }}" target="_blank" class="row">
                                        <b>Physical disability</b>
                                        <div class="track" style="--c:#2f6fd0;--w:{{ round(($disability['physical'] ?? 0) / $disMax * 100) }}%"><u></u></div>
                                        <em class="num">{{ $fmt($disability['physical'] ?? 0) }}</em>
                                    </a>
                                    <a href="{{ $detailUrl(['metric' => 'disability', 'category' => 'visual']) }}" target="_blank" class="row">
                                        <b>Visual impairment</b>
                                        <div class="track" style="--c:#7b3fa0;--w:{{ round(($disability['visual'] ?? 0) / $disMax * 100) }}%"><u></u></div>
                                        <em class="num">{{ $fmt($disability['visual'] ?? 0) }}</em>
                                    </a>
                                    <a href="{{ $detailUrl(['metric' => 'disability', 'category' => 'hearing']) }}" target="_blank" class="row">
                                        <b>Hearing impairment</b>
                                        <div class="track" style="--c:#1e8e3e;--w:{{ round(($disability['hearing'] ?? 0) / $disMax * 100) }}%"><u></u></div>
                                        <em class="num">{{ $fmt($disability['hearing'] ?? 0) }}</em>
                                    </a>
                                    <a href="{{ $detailUrl(['metric' => 'disability', 'category' => 'slow']) }}" target="_blank" class="row">
                                        <b>Slow learners</b>
                                        <div class="track" style="--c:#e09b2d;--w:{{ round(($disability['slow'] ?? 0) / $disMax * 100) }}%"><u></u></div>
                                        <em class="num">{{ $fmt($disability['slow'] ?? 0) }}</em>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="nd-sec"><h2>Division-wise Summary</h2></div>
                        <div class="nd-tw">
                            <table class="nd-table">
                                <thead>
                                    <tr>
                                        <th>Administrative Division</th>
                                        <th>Nashemans</th>
                                        <th>Capacity</th>
                                        <th>Currently Enrolled</th>
                                        <th>Boarders</th>
                                        <th>Day Scholars</th>
                                        <th>Admissions</th>
                                        <th>Passed Out</th>
                                        <th>Certificates</th>
                                        <th>Job Placements</th>
                                        <th>Counselling Sessions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($divisionRows as $row)
                                    <tr>
                                        <td class="nm"><a href="{{ $detailUrl(['metric' => 'all', 'division' => $row->division]) }}" target="_blank" class="nd-tlink">{{ $row->division }}</a></td>
                                        <td class="num"><a href="{{ $detailUrl(['metric' => 'all', 'division' => $row->division]) }}" target="_blank" class="nd-tlink">{{ $fmt($row->nashemans) }}</a></td>
                                        <td class="num"><a href="{{ $detailUrl(['metric' => 'capacity', 'division' => $row->division]) }}" target="_blank" class="nd-tlink">{{ $fmt($row->capacity) }}</a></td>
                                        <td class="num"><a href="{{ $detailUrl(['metric' => 'enrolled', 'division' => $row->division]) }}" target="_blank" class="nd-tlink">{{ $fmt($row->enrolled) }}</a></td>
                                        <td class="num"><a href="{{ $detailUrl(['metric' => 'boarders', 'division' => $row->division]) }}" target="_blank" class="nd-tlink">{{ $fmt($row->boarders) }}</a></td>
                                        <td class="num"><a href="{{ $detailUrl(['metric' => 'day_scholars', 'division' => $row->division]) }}" target="_blank" class="nd-tlink">{{ $fmt($row->day_scholars) }}</a></td>
                                        <td class="num"><a href="{{ $detailUrl(['metric' => 'admissions', 'division' => $row->division]) }}" target="_blank" class="nd-tlink">{{ $fmt($row->admissions) }}</a></td>
                                        <td class="num"><a href="{{ $detailUrl(['metric' => 'passed_out', 'division' => $row->division]) }}" target="_blank" class="nd-tlink">{{ $fmt($row->passed_out) }}</a></td>
                                        <td class="num"><a href="{{ $detailUrl(['metric' => 'certificates', 'division' => $row->division]) }}" target="_blank" class="nd-tlink">{{ $fmt($row->certificates) }}</a></td>
                                        <td class="num"><a href="{{ $detailUrl(['metric' => 'job_placements', 'division' => $row->division]) }}" target="_blank" class="nd-tlink">{{ $fmt($row->job_placements) }}</a></td>
                                        <td class="num"><a href="{{ $detailUrl(['metric' => 'counselling', 'division' => $row->division]) }}" target="_blank" class="nd-tlink">{{ $fmt($row->counselling) }}</a></td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="11">No division data available.</td></tr>
                                    @endforelse
                                    <tr class="total">
                                        <td><a href="{{ $detailUrl(['metric' => 'all']) }}" target="_blank" class="nd-tlink">PROVINCIAL TOTAL</a></td>
                                        <td class="num"><a href="{{ $detailUrl(['metric' => 'all']) }}" target="_blank" class="nd-tlink">{{ $fmt($kpis['sites'] ?? 0) }}</a></td>
                                        <td class="num"><a href="{{ $detailUrl(['metric' => 'capacity']) }}" target="_blank" class="nd-tlink">{{ $fmt($kpis['capacity'] ?? 0) }}</a></td>
                                        <td class="num"><a href="{{ $detailUrl(['metric' => 'enrolled']) }}" target="_blank" class="nd-tlink">{{ $fmt($kpis['enrolled'] ?? 0) }}</a></td>
                                        <td class="num"><a href="{{ $detailUrl(['metric' => 'boarders']) }}" target="_blank" class="nd-tlink">{{ $fmt($boarders) }}</a></td>
                                        <td class="num"><a href="{{ $detailUrl(['metric' => 'day_scholars']) }}" target="_blank" class="nd-tlink">{{ $fmt($dayScholars) }}</a></td>
                                        <td class="num"><a href="{{ $detailUrl(['metric' => 'admissions']) }}" target="_blank" class="nd-tlink">{{ $fmt($kpis['admissions'] ?? 0) }}</a></td>
                                        <td class="num"><a href="{{ $detailUrl(['metric' => 'passed_out']) }}" target="_blank" class="nd-tlink">{{ $fmt($kpis['passed_out'] ?? 0) }}</a></td>
                                        <td class="num"><a href="{{ $detailUrl(['metric' => 'certificates']) }}" target="_blank" class="nd-tlink">{{ $fmt($kpis['certificates'] ?? 0) }}</a></td>
                                        <td class="num"><a href="{{ $detailUrl(['metric' => 'job_placements']) }}" target="_blank" class="nd-tlink">{{ $fmt($kpis['job_placements'] ?? 0) }}</a></td>
                                        <td class="num"><a href="{{ $detailUrl(['metric' => 'counselling']) }}" target="_blank" class="nd-tlink">{{ $fmt($kpis['counselling'] ?? 0) }}</a></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        {{-- ========== PAGE 3 style: Institute + courses ========== --}}
                        <section class="nd-banner" style="margin-top:28px" aria-label="Institute-wise dashboard">
                            <div>
                                <h1>Nasheman Daily Operational Dashboard</h1>
                                <p>Institute-wise training, rehabilitation &amp; service delivery | {{ $fmt($kpis['sites'] ?? 0) }} nashemans</p>
                            </div>
                        </section>

                        <div class="nd-sec"><h2>Institute-wise Operational Summary</h2></div>
                        <div class="nd-tw">
                            <table class="nd-table">
                                <thead>
                                    <tr>
                                        <th>Nasheman / Institute</th>
                                        <th>District</th>
                                        <th>Capacity</th>
                                        <th>Currently Enrolled</th>
                                        <th>Boarders</th>
                                        <th>Day Scholars</th>
                                        <th>Admissions</th>
                                        <th>Passed Out</th>
                                        <th>Certificates</th>
                                        <th>Job Placements</th>
                                        <th>Counselling Sessions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($instituteRows as $row)
                                    <tr>
                                        <td class="nm"><a href="{{ $detailUrl(['metric' => 'all', 'center_id' => $row->mid]) }}" target="_blank" class="nd-tlink">{{ $row->institute ?: '—' }}</a></td>
                                        <td><a href="{{ $detailUrl(['metric' => 'all', 'center_id' => $row->mid]) }}" target="_blank" class="nd-tlink">{{ $row->district ?: '—' }}</a></td>
                                        <td class="num"><a href="{{ $detailUrl(['metric' => 'capacity', 'center_id' => $row->mid]) }}" target="_blank" class="nd-tlink">{{ $fmt($row->capacity) }}</a></td>
                                        <td class="num"><a href="{{ $detailUrl(['metric' => 'enrolled', 'center_id' => $row->mid]) }}" target="_blank" class="nd-tlink">{{ $fmt($row->enrolled) }}</a></td>
                                        <td class="num"><a href="{{ $detailUrl(['metric' => 'boarders', 'center_id' => $row->mid]) }}" target="_blank" class="nd-tlink">{{ $fmt($row->boarders) }}</a></td>
                                        <td class="num"><a href="{{ $detailUrl(['metric' => 'day_scholars', 'center_id' => $row->mid]) }}" target="_blank" class="nd-tlink">{{ $fmt($row->day_scholars) }}</a></td>
                                        <td class="num"><a href="{{ $detailUrl(['metric' => 'admissions', 'center_id' => $row->mid]) }}" target="_blank" class="nd-tlink">{{ $fmt($row->admissions) }}</a></td>
                                        <td class="num"><a href="{{ $detailUrl(['metric' => 'passed_out', 'center_id' => $row->mid]) }}" target="_blank" class="nd-tlink">{{ $fmt($row->passed_out) }}</a></td>
                                        <td class="num"><a href="{{ $detailUrl(['metric' => 'certificates', 'center_id' => $row->mid]) }}" target="_blank" class="nd-tlink">{{ $fmt($row->certificates) }}</a></td>
                                        <td class="num"><a href="{{ $detailUrl(['metric' => 'job_placements', 'center_id' => $row->mid]) }}" target="_blank" class="nd-tlink">{{ $fmt($row->job_placements) }}</a></td>
                                        <td class="num"><a href="{{ $detailUrl(['metric' => 'counselling', 'center_id' => $row->mid]) }}" target="_blank" class="nd-tlink">{{ $fmt($row->counselling) }}</a></td>
                                    </tr>
                                    @empty
                                    <tr><td colspan="11">No institute data available.</td></tr>
                                    @endforelse
                                    <tr class="total">
                                        <td><a href="{{ $detailUrl(['metric' => 'all']) }}" target="_blank" class="nd-tlink">PROVINCIAL TOTAL</a></td>
                                        <td><a href="{{ $detailUrl(['metric' => 'all']) }}" target="_blank" class="nd-tlink">{{ $fmt($kpis['sites'] ?? 0) }} sites</a></td>
                                        <td class="num"><a href="{{ $detailUrl(['metric' => 'capacity']) }}" target="_blank" class="nd-tlink">{{ $fmt($kpis['capacity'] ?? 0) }}</a></td>
                                        <td class="num"><a href="{{ $detailUrl(['metric' => 'enrolled']) }}" target="_blank" class="nd-tlink">{{ $fmt($kpis['enrolled'] ?? 0) }}</a></td>
                                        <td class="num"><a href="{{ $detailUrl(['metric' => 'boarders']) }}" target="_blank" class="nd-tlink">{{ $fmt($boarders) }}</a></td>
                                        <td class="num"><a href="{{ $detailUrl(['metric' => 'day_scholars']) }}" target="_blank" class="nd-tlink">{{ $fmt($dayScholars) }}</a></td>
                                        <td class="num"><a href="{{ $detailUrl(['metric' => 'admissions']) }}" target="_blank" class="nd-tlink">{{ $fmt($kpis['admissions'] ?? 0) }}</a></td>
                                        <td class="num"><a href="{{ $detailUrl(['metric' => 'passed_out']) }}" target="_blank" class="nd-tlink">{{ $fmt($kpis['passed_out'] ?? 0) }}</a></td>
                                        <td class="num"><a href="{{ $detailUrl(['metric' => 'certificates']) }}" target="_blank" class="nd-tlink">{{ $fmt($kpis['certificates'] ?? 0) }}</a></td>
                                        <td class="num"><a href="{{ $detailUrl(['metric' => 'job_placements']) }}" target="_blank" class="nd-tlink">{{ $fmt($kpis['job_placements'] ?? 0) }}</a></td>
                                        <td class="num"><a href="{{ $detailUrl(['metric' => 'counselling']) }}" target="_blank" class="nd-tlink">{{ $fmt($kpis['counselling'] ?? 0) }}</a></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="nd-sec"><h2>Course-wise Enrolment — Top Training Areas</h2></div>
                        <div class="nd-panel nd-course">
                            <div class="nd-hbar">
                                @forelse($courseRows as $i => $course)
                                <a href="{{ $detailUrl(['metric' => 'course', 'course_id' => $course->course_id ?? null]) }}" target="_blank" class="row">
                                    <b>{{ $course->course }}</b>
                                    <div class="track" style="--c:{{ $courseColors[$i % count($courseColors)] }};--w:{{ round($course->cnt / $courseMax * 100) }}%"><u></u></div>
                                    <em class="num">{{ $fmt($course->cnt) }}</em>
                                </a>
                                @empty
                                <p class="nd-foot" style="margin:0">No course enrolment data available.</p>
                                @endforelse
                            </div>
                        </div>

                        <p class="nd-foot">
                            Reporting period: {{ $periodLabel }} ({{ $periodStart }} → {{ $periodEnd }}).
                            Figures are drawn from Nasheman MIS records. Job placements show 0 until a dedicated MIS field is available.
                        </p>
                    </div>

                    @endsection
                </div>
            </div>
        </div>
</x-app-layout>
