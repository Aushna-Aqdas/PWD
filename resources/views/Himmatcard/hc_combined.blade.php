@extends('layouts.app')

@section('content')
<script src="https://cdn.tailwindcss.com"></script>

<div class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen py-12 px-4">
<div class="max-w-6xl mx-auto">

    <h1 class="text-center text-5xl font-bold text-indigo-800 mb-8">Himmat Card – Issues</h1>

    <div class="flex justify-center gap-4 mb-10">
        <a href="{{ url('/director/himmatcard') }}" class="px-6 py-3 rounded-xl font-bold bg-white text-indigo-700 border-2 border-indigo-700 shadow hover:bg-indigo-50">
            Tranche Dashboard
        </a>
        <a href="{{ route('bvs.combined') }}" class="px-6 py-3 rounded-xl font-bold bg-indigo-700 text-white shadow">
            Combined Report
        </a>
    </div>

    <div class="bg-white rounded-3xl shadow-2xl border-4 border-indigo-500 overflow-hidden">
        <div class="bg-gradient-to-r from-indigo-600 to-green-600 text-white p-6 text-center">
            <h2 class="text-2xl font-bold" id="chartTitle">Loading...</h2>
            <p class="text-xl mt-1" id="chartTotal"></p>
            <p class="text-sm mt-1 opacity-90">Click on any bar or pie slice to view full data in a new tab</p>
        </div>

        <div id="chartError" class="hidden p-6 text-center text-red-600 font-semibold"></div>
         <div class="flex flex-wrap justify-center gap-3 px-8 pt-6">
    <button id="downloadAll" class="px-5 py-2 bg-indigo-700 text-white font-bold rounded-lg shadow">⬇ Download All (Stats + Pie + Bar)</button>
    <button id="downloadStats" class="px-5 py-2 bg-white text-indigo-700 border-2 border-indigo-700 font-semibold rounded-lg">Stats CSV</button>
    <a href="{{ route('bvs.combined.export') }}" class="px-5 py-2 bg-white text-green-700 border-2 border-green-700 font-semibold rounded-lg">Full Data CSV</a>
</div>

        <div class="grid md:grid-cols-2 gap-8 p-8">
            <div>
                <div style="height:380px"><canvas id="pieChart"></canvas></div>
                <button id="downloadPie" class="mt-4 px-4 py-2 bg-indigo-600 text-white rounded-lg">Download Pie</button>
            </div>
            <div>
                <div style="height:380px"><canvas id="barChart"></canvas></div>
                <button id="downloadBar" class="mt-4 px-4 py-2 bg-green-600 text-white rounded-lg">Download Bar</button>
            </div>
        </div>

        <div class="px-8 pb-8">
            <table class="w-full text-left">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="px-6 py-3 font-semibold">Status</th>
                        <th class="px-6 py-3 font-semibold text-right">Accounts</th>
                    </tr>
                </thead>
                <tbody id="tableBody"></tbody>
            </table>
        </div>
    </div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    const detailsBase = "{{ route('bvs.combined.details') }}";
    const openDetails = id => window.open(detailsBase + '/' + id, '_blank');

    // PNG download mein transparent ki jagah white background
    const whiteBg = {
        id: 'whiteBg',
        beforeDraw: (chart) => {
            const c = chart.ctx;
            c.save();
            c.globalCompositeOperation = 'destination-over';
            c.fillStyle = '#ffffff';
            c.fillRect(0, 0, chart.width, chart.height);
            c.restore();
        }
    };

    const saveBlob = (blob, name) => {
        const a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        a.download = name;
        document.body.appendChild(a);
        a.click();
        a.remove();
        setTimeout(() => URL.revokeObjectURL(a.href), 1000);
    };
    const savePng = (id, name) => {
        const a = document.createElement('a');
        a.href = document.getElementById(id).toDataURL('image/png');
        a.download = name;
        a.click();
    };
    const wait = ms => new Promise(r => setTimeout(r, ms));

    fetch("{{ route('bvs.combined.chart') }}", { headers: { 'Accept': 'application/json' } })
        .then(r => { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
        .then(data => {
            const labels = data.chartData.map(i => i.bvs_status_name ?? 'Unknown');
            const ids    = data.chartData.map(i => i.bvs_id ?? 'all');
            const counts = data.chartData.map(i => Number(i.account_count));
            const total  = Number(data.totalCount);
            const colors = ["#FF6384","#36A2EB","#FFCE56","#4CAF50","#FF9800","#8E44AD",
                            "#E74C3C","#2ECC71","#3498DB","#F1C40F","#1ABC9C","#D35400"];

            document.getElementById('chartTitle').innerText = data.title;
            document.getElementById('chartTotal').innerText = 'Total Issues: ' + total.toLocaleString();

            const clickOpts = {
                onClick: (evt, els) => { if (els.length) openDetails(ids[els[0].index]); },
                onHover: (evt, els) => { evt.native.target.style.cursor = els.length ? 'pointer' : 'default'; }
            };

            new Chart(document.getElementById("pieChart"), {
                type: "pie",
                data: { labels, datasets: [{ data: counts, backgroundColor: colors }] },
                options: {
                    responsive: true, maintainAspectRatio: false, ...clickOpts,
                    plugins: {
                        datalabels: { color: '#fff', font: { weight: 'bold' }, formatter: v => Number(v).toLocaleString() }
                    }
                },
                plugins: [ChartDataLabels, whiteBg]
            });

            new Chart(document.getElementById("barChart"), {
                type: "bar",
                data: { labels, datasets: [{ label: "Data Issues", data: counts, backgroundColor: colors }] },
                options: {
                    responsive: true, maintainAspectRatio: false, ...clickOpts,
                    plugins: {
                        legend: { display: false },
                        datalabels: { anchor: 'end', align: 'top', font: { weight: 'bold', size: 14 }, formatter: v => Number(v).toLocaleString() }
                    },
                    scales: { y: { beginAtZero: true } }
                },
                plugins: [ChartDataLabels, whiteBg]
            });

            // Table
            const tb = document.getElementById('tableBody');
            labels.forEach((l, i) => {
                tb.insertAdjacentHTML('beforeend',
                    `<tr class="border-b hover:bg-gray-50 cursor-pointer" onclick="window.open('${detailsBase}/${ids[i]}','_blank')">
                        <td class="px-6 py-4 font-medium text-gray-700">${l}</td>
                        <td class="px-6 py-4 text-right text-2xl font-bold text-indigo-600 underline">${counts[i].toLocaleString()}</td>
                    </tr>`);
            });
            tb.insertAdjacentHTML('beforeend',
                `<tr class="bg-green-50 border-t-4 border-green-600 hover:bg-green-100 cursor-pointer" onclick="window.open('${detailsBase}/all','_blank')">
                    <td class="px-6 py-4 text-xl font-black">Total</td>
                    <td class="px-6 py-4 text-right text-4xl font-black text-green-700 underline">${total.toLocaleString()}</td>
                </tr>`);

            // ---------- Downloads ----------
            const downloadStats = () => {
                const esc = s => '"' + String(s).replace(/"/g, '""') + '"';
                const lines = ['BVS Status,Accounts,Percentage'];
                labels.forEach((l, i) => {
                    const pct = total ? ((counts[i] / total) * 100).toFixed(2) + '%' : '0%';
                    lines.push(esc(l) + ',' + counts[i] + ',' + pct);
                });
                lines.push('Total,' + total + ',100%');
                saveBlob(new Blob(["\uFEFF" + lines.join("\n")], { type: 'text/csv;charset=utf-8;' }), 'bvs-stats.csv');
            };

            document.getElementById('downloadStats').onclick = downloadStats;
            document.getElementById('downloadPie').onclick   = () => savePng('pieChart', 'bvs-pie-chart.png');
            document.getElementById('downloadBar').onclick   = () => savePng('barChart', 'bvs-bar-chart.png');

            document.getElementById('downloadAll').onclick = async () => {
                downloadStats();           await wait(500);
                savePng('pieChart', 'bvs-pie-chart.png'); await wait(500);
                savePng('barChart', 'bvs-bar-chart.png');
            };
        })
        .catch(err => {
            document.getElementById('chartTitle').innerText = 'Unable to Load Chart';
            const box = document.getElementById('chartError');
            box.classList.remove('hidden');
            box.innerText = 'Failed to load chart data: ' + err.message;
        });
});
</script>
@endsection