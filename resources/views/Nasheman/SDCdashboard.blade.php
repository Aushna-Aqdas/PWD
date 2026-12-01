<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nasheeman Centers Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;600;700;800&family=Barlow:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --navy:       #0f2d4a;
            --navy-mid:   #1a3a5c;
            --navy-light: #1e4976;
            --gold:       #f0a500;
            --gold-light: #fbbf24;
            --gold-pale:  #fef3c7;
            --border:     #87837a;
            --row-odd:    #ffffff;
            --row-even:   #fefaf0;
            --text-dark:  #0f2d4a;
            --female:     #f9a8d4;
            --female-txt: #831843;
            --male:       #93c5fd;
            --male-txt:   #1e3a8a;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Barlow', sans-serif;
            background: #eae4d5;
            min-height: 100vh;
        }

        /* ── GENDER BAR ── */
        .gender-bar {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }
        .gender-bar .cell {
            background: var(--gold);
            color: var(--navy);
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 20px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            padding: 11px 28px;
            text-align: center;
        }
        .gender-bar .cell:first-child { border-right: 3px solid var(--navy); }

        /* ── HEADER ── */
        .dash-header {
            background: var(--navy);
            padding: 14px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
        }
        .dash-title {
            font-family: 'Barlow Condensed', sans-serif;
            color: var(--gold);
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
        }
        .dash-subtitle {
            color: #7aafd4;
            font-size: 12px;
            margin-top: 3px;
            letter-spacing: 0.5px;
        }
        .search-box {
            background: rgba(255,255,255,0.08);
            border: 1.5px solid var(--gold);
            border-radius: 7px;
            color: #fff;
            padding: 8px 16px;
            font-size: 13px;
            font-family: 'Barlow', sans-serif;
            outline: none;
            width: 260px;
            transition: background 0.2s;
        }
        .search-box::placeholder { color: #7aafd4; }
        .search-box:focus { background: rgba(255,255,255,0.14); }

        /* ── TABLE ── */
        .table-wrap { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 1100px;
        }

        /* GROUP HEADER */
        thead tr.group-row th {
            background: var(--gold);
            color: var(--navy);
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 18px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 7px 10px;
            border: 1px solid var(--border);
            text-align: center;
        }
        thead tr.group-row th.split-group {
            border-bottom: 2px solid var(--navy);
        }

        /* SUB-GROUP (♀ / ♂ labels inside split groups) */
        thead tr.sub-row th {
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 15px;
            font-weight: 700;
            padding: 5px 8px;
            border: 1px solid var(--border);
            text-align: center;
            white-space: nowrap;
            cursor: pointer;
            user-select: none;
        }
        thead tr.sub-row th.f-head {
            background: #fce7f3;
            color: var(--female-txt);
        }
        thead tr.sub-row th.m-head {
            background: #dbeafe;
            color: var(--male-txt);
        }
        thead tr.sub-row th.plain-head {
            background: var(--gold);
            color: var(--navy);
        }
        thead tr.sub-row th:hover { filter: brightness(0.94); }

        /* COLUMN HEADER ROW (original single-row headers) */
        thead tr.col-row th {
            background: var(--gold);
            color: var(--navy);
            font-family: 'Barlow Condensed', sans-serif;
            font-size: 18px;
            font-weight: 700;
            letter-spacing: 1px;
            padding: 9px 12px;
            border: 1px solid var(--border);
            white-space: nowrap;
            cursor: pointer;
            user-select: none;
            text-align: center;
        }
        thead tr.col-row th:hover { background: #e09900; }

        /* BODY */
        tbody tr { transition: background 0.15s; }
        tbody tr:nth-child(odd)  { background: var(--row-odd); }
        tbody tr:nth-child(even) { background: var(--row-even); }
        tbody tr:hover { background: #fff3cc !important; }

        tbody td {
            padding: 8px 10px;
            border: 1px solid #e5d090;
            font-size: 13px;
            color: var(--text-dark);
            vertical-align: middle;
            text-align: center;
        }
        tbody td.left { text-align: left; }
        tbody td.bold { font-weight: 600; }

        /* gender cell tints */
        tbody td.f-cell { background: rgba(249,168,212,0.15); color: var(--female-txt); font-weight: 600; }
        tbody td.m-cell { background: rgba(147,197,253,0.15); color: var(--male-txt);   font-weight: 600; }

        /* BADGES */
        .badge {
            display: inline-block;
            border-radius: 12px;
            padding: 2px 11px;
            font-weight: 700;
            font-size: 12px;
        }
        .badge-residents { background: var(--navy); color: var(--gold); }
        .badge-current   { background: #dcfce7; color: #166534; }
        .badge-today     { background: #fde68a; color: #92400e; }
        .badge-yesterday { background: #e0f2fe; color: #0369a1; }
        .badge-earlier   { background: #f1f5f9; color: #475569; }

        /* female / male mini badges */
        .badge-f { background: #fce7f3; color: var(--female-txt); border-radius: 10px; padding: 2px 9px; font-size: 12px; font-weight: 700; }
        .badge-m { background: #dbeafe; color: var(--male-txt);   border-radius: 10px; padding: 2px 9px; font-size: 12px; font-weight: 700; }

        /* FOOTER */
        tfoot tr td {
            background: var(--navy);
            color: var(--gold);
            font-family: 'Barlow Condensed', sans-serif;
            font-weight: 700;
            font-size: 13px;
            padding: 9px 10px;
            border: 1px solid var(--navy-light);
            text-align: center;
        }
        tfoot tr td.label-cell {
            text-align: right;
            color: #7aafd4;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 1px;
        }

        /* LEGEND */
        .legend-bar {
            background: var(--navy-mid);
            padding: 8px 28px;
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        .legend-total {
            margin-left: auto;
            color: #aac4e0;
            font-size: 12px;
            font-family: 'Barlow Condensed', sans-serif;
            letter-spacing: 1px;
        }
        .legend-total strong { color: var(--gold); }

        .sort-icon { font-size: 10px; margin-left: 3px; opacity: 0.5; }
        th.sorted .sort-icon { opacity: 1; }

        .no-data td { text-align: center; padding: 32px; color: #999; font-style: italic; }
    </style>
</head>
<body>

    <!-- HEADER -->
    <div class="dash-header">
        <div>
            <div class="dash-title">Skill Development Centers For (PWD) Dashboard</div>
            <div class="dash-subtitle">Admission &amp; Residents Overview &bull; {{ now()->format('d F Y') }}</div>
        </div>
        <input class="search-box" type="text" id="searchInput" placeholder="Search district or center..." onkeyup="filterTable()">
    </div>

    <!-- GENDER SUMMARY BAR -->
    <div class="gender-bar">
        <div class="cell">♀ Total Female = {{ number_format($totalGirls) }}</div>
        <div class="cell">♂ Total Males= {{ number_format($totalBoys) }}</div>
    </div>

    <!-- TABLE -->
    <div class="table-wrap">
        <table id="mainTable">
            <thead>
                <!-- ROW 1: group labels -->
                <tr class="group-row">
                    <th rowspan="2">#</th>
                    <th rowspan="2" style="text-align:left;">District</th>
                    <th rowspan="2">CH</th>
                    <th colspan="2" class="split-group">Current Residents</th>
                    <th colspan="2" class="split-group">Current Month Admissions</th>
                    <th colspan="2" class="split-group">Last Month Admissions</th>
                    <th rowspan="2">Last Date</th>
                    <th rowspan="2">Latest Activity</th>
                </tr>
                <!-- ROW 2: ♀ / ♂ sub-headers -->
                <tr class="sub-row">
                    <th class="f-head" onclick="sortTable(3)">♀ Female<span class="sort-icon">⇅</span></th>
                    <th class="m-head" onclick="sortTable(4)">♂ Male<span class="sort-icon">⇅</span></th>

                    <th class="f-head" onclick="sortTable(5)">♀ Female<span class="sort-icon">⇅</span></th>
                    <th class="m-head" onclick="sortTable(6)">♂ Male<span class="sort-icon">⇅</span></th>

                    <th class="f-head" onclick="sortTable(7)">♀ Female<span class="sort-icon">⇅</span></th>
                    <th class="m-head" onclick="sortTable(8)">♂ Male<span class="sort-icon">⇅</span></th>
                </tr>
            </thead>

            <tbody id="tableBody">
                @forelse($data as $i => $row)
                    @php
                        $lastDate = $row->last_admission_date;
                        $today    = now()->toDateString();
                        $yesterday = now()->subDay()->toDateString();
                        if ($lastDate === $today)         { $badgeClass = 'badge-today';     $activityLabel = 'Today'; }
                        elseif ($lastDate === $yesterday) { $badgeClass = 'badge-yesterday'; $activityLabel = 'Yesterday'; }
                        else                              { $badgeClass = 'badge-earlier';   $activityLabel = $lastDate ?? '—'; }
                    @endphp
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td class="left bold">{{ $row->district ?? '—' }}</td>
                        <td>{{ $row->nasheman_center ?? '—' }}</td>

                        {{-- Current Residents --}}
                        <td class="f-cell"><span class="badge-f">{{ $row->current_residents_female ?? 0 }}</span></td>
                        <td class="m-cell"><span class="badge-m">{{ $row->current_residents_male ?? 0 }}</span></td>

                        {{-- Current Month Admissions --}}
                        <td class="f-cell"><span class="badge-f">{{ $row->current_month_admissions_female ?? 0 }}</span></td>
                        <td class="m-cell"><span class="badge-m">{{ $row->current_month_admissions_male ?? 0 }}</span></td>

                        {{-- Last Month Admissions --}}
                        <td class="f-cell"><span class="badge-f">{{ $row->last_month_admissions_female ?? 0 }}</span></td>
                        <td class="m-cell"><span class="badge-m">{{ $row->last_month_admissions_male ?? 0 }}</span></td>

                        <td style="font-size:12px;">{{ $lastDate ?? '—' }}</td>
                        <td><span class="badge {{ $badgeClass }}">{{ $activityLabel }}</span></td>
                    </tr>
                @empty
                    <tr class="no-data"><td colspan="11">No data found.</td></tr>
                @endforelse
            </tbody>

            <tfoot>
                <tr>
                    <td class="label-cell" colspan="3">TOTALS</td>
                    {{-- Current Residents --}}
                    <td>{{ collect($data)->sum('current_residents_female') }}</td>
                    <td>{{ collect($data)->sum('current_residents_male') }}</td>
                    {{-- Current Month --}}
                    <td>{{ collect($data)->sum('current_month_admissions_female') }}</td>
                    <td>{{ collect($data)->sum('current_month_admissions_male') }}</td>
                    {{-- Last Month --}}
                    <td>{{ collect($data)->sum('last_month_admissions_female') }}</td>
                    <td>{{ collect($data)->sum('last_month_admissions_male') }}</td>
                    <td></td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <!-- LEGEND -->
    <div class="legend-bar">
        <span class="legend-total">
            ♀ Total Female: <strong>{{ $totalGirls }}</strong>
            &nbsp;|&nbsp;
            ♂ Total Males: <strong>{{ $totalBoys }}</strong>
            &nbsp;|&nbsp;
            Total: <strong>{{ $totalGirls + $totalBoys }}</strong>
        </span>
    </div>

    <script>
        function filterTable() {
            const q = document.getElementById('searchInput').value.toLowerCase();
            document.querySelectorAll('#tableBody tr').forEach(row => {
                row.style.display = row.innerText.toLowerCase().includes(q) ? '' : 'none';
            });
        }

        let sortDir = {};
        function sortTable(colIndex) {
            const tbody = document.getElementById('tableBody');
            const rows  = Array.from(tbody.querySelectorAll('tr'));
            sortDir[colIndex] = !sortDir[colIndex];

            rows.sort((a, b) => {
                const aVal = a.cells[colIndex]?.innerText.trim() ?? '';
                const bVal = b.cells[colIndex]?.innerText.trim() ?? '';
                const aNum = parseFloat(aVal), bNum = parseFloat(bVal);
                if (!isNaN(aNum) && !isNaN(bNum)) return sortDir[colIndex] ? aNum - bNum : bNum - aNum;
                return sortDir[colIndex] ? aVal.localeCompare(bVal) : bVal.localeCompare(aVal);
            });

            rows.forEach(row => tbody.appendChild(row));

            document.querySelectorAll('.sub-row th, .col-row th').forEach(th => {
                th.classList.remove('sorted');
                const ic = th.querySelector('.sort-icon');
                if (ic) ic.textContent = '⇅';
            });
            const allTh = document.querySelectorAll('.sub-row th');
            // map sub-row th index to col index offset
            const subMap = { 3:0, 4:1, 5:2, 6:3, 7:4, 8:5 };
            const subIdx = subMap[colIndex];
            if (subIdx !== undefined) {
                allTh[subIdx].classList.add('sorted');
                const ic = allTh[subIdx].querySelector('.sort-icon');
                if (ic) ic.textContent = sortDir[colIndex] ? '▲' : '▼';
            }
        }
    </script>
</body>
</html>