@extends('layouts.app')

@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Himmat Card - Issues Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .tranche-btn { transition: all 0.3s ease; min-width: 120px; }
        .tranche-btn:hover { transform: translateY(-8px) scale(1.05); box-shadow: 0 15px 30px rgba(0,0,0,0.2); }
        .active-tranche { transform: scale(1.1)!important; box-shadow: 0 0 0 6px rgba(34,197,94,0.4)!important; font-weight: 900; }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen py-12 px-4">

@php
    $hasSelection = !empty($current_batch) && !empty($current_tranche);

    // Chart data URL: selected tranche ya (default) sab tranches ka sum
    $chartUrl = $hasSelection
        ? route('bvs.report.chart', [$current_batch, $current_tranche])
        : route('bvs.report.chart');

    // "Show All" link - apne index route ka naam yahan set karein
    $indexUrl = \Illuminate\Support\Facades\Route::has('bvs.report.index')
        ? route('bvs.report.index')
        : url('/director/himmatcard');
@endphp

<div class="max-w-6xl mx-auto">

    <h1 class="text-center text-5xl font-bold text-indigo-800 mb-16">
        Himmat Card –  Issues Dashboard
    </h1>
    <div class="flex justify-center gap-4 mb-10">
        <a href="{{ $indexUrl }}" class="px-6 py-3 rounded-xl font-bold bg-indigo-700 text-white shadow">
            Tranche Dashboard
        </a>
        <a href="{{ route('bvs.combined') }}" class="px-6 py-3 rounded-xl font-bold bg-white text-indigo-700 border-2 border-indigo-700 shadow hover:bg-indigo-50">
            Combined Report
        </a>
    </div>

    {{-- ================= CHARTS (All by default / selected tranche) ================= --}}
    <div class="bg-white rounded-3xl shadow-2xl border-4 border-indigo-500 overflow-hidden mb-16">
        <div class="bg-gradient-to-r from-indigo-600 to-green-600 text-white p-6 text-center">
            <h2 class="text-3xl font-bold" id="chartTitle">Loading...</h2>
            <p class="text-xl mt-1" id="chartTotal"></p>
            @if($hasSelection)
                <a href="{{ $indexUrl }}"
                   class="inline-block mt-3 px-4 py-2 bg-white text-indigo-700 font-semibold rounded-lg shadow hover:bg-indigo-50">
                    ← Show All Tranches
                </a>
            @endif
        </div>

        <div id="chartError" class="hidden p-6 text-center text-red-600 font-semibold"></div>

        <div class="grid md:grid-cols-2 gap-8 p-8">
            <div>
                <div style="height:350px"><canvas id="pieChart"></canvas></div>
                <button id="downloadPie" class="mt-4 px-4 py-2 bg-indigo-600 text-white rounded-lg">Download Pie</button>
            </div>
            <div>
                <div style="height:350px"><canvas id="barChart"></canvas></div>
                <button id="downloadBar" class="mt-4 px-4 py-2 bg-green-600 text-white rounded-lg">Download Bar</button>
            </div>
        </div>
    </div>

    {{-- ================= BATCH / TRANCHE TILES ================= --}}
    <div class="space-y-10">

        @foreach($batches as $batch => $tranches)
            @php
                if ($batch === 'Batch-1') {
                    $borderClass = 'border-blue-600';
                    $headerClass = 'from-blue-600 to-blue-700';
                } elseif ($batch === 'Batch-2') {
                    $borderClass = 'border-purple-600';
                    $headerClass = 'from-purple-600 to-purple-700';
                } elseif ($batch === 'Batch-3-B') {
                    $borderClass = 'border-orange-600';
                    $headerClass = 'from-orange-600 to-amber-700';
                } else {
                    $borderClass = 'border-green-600';
                    $headerClass = 'from-green-600 to-emerald-700';
                }
            @endphp

            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden border-4 {{ $borderClass }}">

                <div class="bg-gradient-to-r {{ $headerClass }} text-white p-6">
                    <h2 class="text-3xl font-bold text-center tracking-wider">{{ $batch }}</h2>
                </div>

                <div class="p-8 bg-gray-50">
                    <div class="flex flex-wrap justify-start gap-6">
                        @foreach($tranches as $tranche => $date)
                           @php
                                $isActive = ($current_batch ?? '') === $batch && ($current_tranche ?? '') === $tranche;
                                $colors = [
                                    't1' => ['#ef4444', '#ec4899'],
                                    't2' => ['#eab308', '#f97316'],
                                    't3' => ['#22c55e', '#10b981'],
                                    't4' => ['#3b82f6', '#6366f1'],
                                    't5' => ['#a855f7', '#db2777'],
                                    't6' => ['#14b8a6', '#06b6d4'],
                                    't7' => ['#f43f5e', '#dc2626'],
                                    't8' => ['#f59e0b', '#ca8a04'],
                                    't9' => ['#0ea5e9', '#2563eb'],
                                ];
                                $c = $colors[$tranche] ?? ['#6b7280', '#4b5563'];
                            @endphp

                            <a href="{{ route('bvs.report.show', [$batch, $tranche]) }}"
                                style="background-image: linear-gradient(135deg, {{ $c[0] }}, {{ $c[1] }});"
                                class="tranche-btn block text-center rounded-2xl text-white font-bold text-2xl px-10 py-8 shadow-lg {{ $isActive ? 'active-tranche ring-4 ring-green-400' : '' }}">
                                    {{ $tranche }}
                                    <div class="text-sm mt-2 opacity-90">{{ \Carbon\Carbon::parse($date)->format('d M Y') }}</div>
                            </a>
                        @endforeach
                    </div>
                </div>

            </div>
        @endforeach

    </div>

    {{-- ================= SELECTED TRANCHE TABLE ================= --}}
    @if($report)
        <div class="mt-20 bg-white rounded-3xl shadow-2xl border-4 border-green-500 overflow-hidden">
            <div class="bg-gradient-to-r from-indigo-600 to-green-600 text-white p-8 text-center">
                <h2 class="text-4xl font-bold">Himmat Card Issues Report</h2>
                <p class="text-2xl mt-2">{{ $selected }}</p>
            </div>
            <div class="p-10">
                <table class="w-full text-left">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-8 py-5 text-lg font-semibold">Status</th>
                            <th class="px-8 py-5 text-lg font-semibold text-right">Accounts</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($report as $row)
                            @if($row->bvs_status_name === 'Total')
                                <tr class="bg-green-50 border-t-8 border-green-600 hover:bg-green-100 cursor-pointer"
                                    onclick="window.open('{{ route('bvs.report.details', [$current_batch, $current_tranche]) }}', '_blank')">
                                    <td class="px-8 py-6 text-2xl font-black">Total</td>
                                    <td class="px-8 py-6 text-right text-5xl font-black text-green-700 underline">
                                        {{ number_format($row->account_count) }}
                                    </td>
                                </tr>
                            @else
                                <tr class="border-b hover:bg-gray-50 cursor-pointer"
                                    onclick="window.open('{{ route('bvs.report.details.status', [$current_batch, $current_tranche, \Illuminate\Support\Str::slug($row->bvs_status_name)]) }}', '_blank')">
                                    <td class="px-8 py-6 text-lg font-medium text-gray-700">{{ $row->bvs_status_name }}</td>
                                    <td class="px-8 py-6 text-right text-3xl font-bold text-indigo-600 underline">
                                        {{ number_format($row->account_count) }}
                                    </td>
                                </tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    fetch("{{ $chartUrl }}", { headers: { 'Accept': 'application/json' } })
        .then(r => {
            if (!r.ok) throw new Error('HTTP ' + r.status);
            return r.json();
        })
        .then(data => {
            const labels = data.chartData.map(i => i.bvs_status_name);
            const counts = data.chartData.map(i => Number(i.account_count));
            const colors = ["#FF6384","#36A2EB","#FFCE56","#4CAF50","#FF9800","#8E44AD",
                            "#E74C3C","#2ECC71","#3498DB","#F1C40F","#1ABC9C","#D35400"];

            document.getElementById('chartTitle').innerText = data.title;
            document.getElementById('chartTotal').innerText =
                'Total Issues: ' + Number(data.totalCount).toLocaleString();

            new Chart(document.getElementById("pieChart"), {
                type: "pie",
                data: { labels: labels, datasets: [{ data: counts, backgroundColor: colors }] },
                options: { responsive: true, maintainAspectRatio: false }
            });

            new Chart(document.getElementById("barChart"), {
                type: "bar",
                data: {
                    labels: labels,
                    datasets: [{
                        label: "Data Issues",
                        data: counts,
                        backgroundColor: colors,
                        borderColor: colors,
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        datalabels: {
                            anchor: 'end',
                            align: 'top',
                            font: { weight: 'bold', size: 14 },
                            formatter: v => Number(v).toLocaleString()
                        }
                    },
                    scales: { y: { beginAtZero: true } }
                },
                plugins: [ChartDataLabels]
            });

            ['Pie', 'Bar'].forEach(t => {
                document.getElementById('download' + t).onclick = () => {
                    const a = document.createElement('a');
                    a.href = document.getElementById(t.toLowerCase() + 'Chart').toDataURL('image/png');
                    a.download = t.toLowerCase() + '-chart.png';
                    a.click();
                };
            });
        })
        .catch(err => {
            document.getElementById('chartTitle').innerText = 'Unable to Load Chart';
            const box = document.getElementById('chartError');
            box.classList.remove('hidden');
            box.innerText = 'Failed to load chart data: ' + err.message;
        });
});
</script>

</body>
</html>
@endsection