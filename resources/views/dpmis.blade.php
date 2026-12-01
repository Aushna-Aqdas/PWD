<?php
header('X-Frame-Options: ALLOW-FROM https://swd.punjab.gov.pk/');
header("Content-Security-Policy: frame-ancestors 'self' https://swd.punjab.gov.pk/;");
?>
<!DOCTYPE html>
<html lang="en">
<head> <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Himmat Card </title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&amp;display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #ecfdf5;
            margin: 0;
            padding: 0;
        }
        header {
            background: linear-gradient(135deg, #0f766e, #134e4a);
            color:  #ffffff;
            text-align: center;
            padding: 10px 0;
            font-weight: 800;
            font-size: 1.6rem;
        }
        .container-main {
            padding: 1rem;
        }

        /* Row: cards + chart side-by-side */
        .dashboard-row {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            align-items: stretch;
            justify-content: center;
        }

        /* Left column for cards */
        .cards-column {
            display: flex;
            flex-direction: column;
            gap: 10px;
            flex: 0 0 280px;
        }

        /* Card design */
        .stat-card {
            background: white;
            border-radius: 14px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
            border: 1px solid rgba(20, 184, 166, 0.15);
            padding: 1rem 1.3rem;
            text-align: center;
        }
        .stat-card h5 {
            color: #0f766e;
            font-weight: 800;
            margin-bottom: 0.3rem;
        }
        .stat-card h3 {
            color: #134e4a;
            font-size: 1.7rem;
            font-weight: 900;
        }
        .batches {
            font-size: 1.5rem;
            margin-top: 0.5rem;
        }
        .batches strong {
            font-size: 1.5rem;
        }
        .batches span {
           font-weight: 800; /* Makes the labels bold */
        }

        /* Right column for chart */
        .chart-box {
    background: white;
    border-radius: 14px;
    padding: 1rem;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    border: 1px solid rgba(20, 184, 166, 0.15);
    flex: 1;
    min-width: 500px;
    max-width: 1500px;   /* optional: max width */
    height: 300px;      /* fix the height */
}
canvas#districtChart {
    width: 100% !important;
    height: 100% !important;   /* fill parent height */
}

        .chart-box h5 {
            text-align: center;
            color: #0f766e;
            font-weight: 800;
            margin-bottom: 0.5rem;
        }
         .chart-canvas { flex: 0; min-height: 0; }

        /* Responsive fix */
        @media (max-width: 992px) {
            .dashboard-row {
                flex-direction: column;
                align-items: center;
            }
            .cards-column {
                flex-direction: row;
                justify-content: center;
                flex-wrap: wrap;
            }
            .chart-box {
                width: 100%;
            }
        }
    </style>
</head>
<body>
<header>HimmatCard Cash Transaction</header>

<div class="container-main">
    <div class="dashboard-row">
        <!-- Left: Cards -->
        <div class="cards-column">
            <!-- Total Card -->
            <div class="stat-card">
                <div class="d-flex align-items-center justify-content-center gap-2">
                <div class="icon" style="color: #0f766e;">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="30" height="30">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                <h5>Total Beneficiaries</h5>
                </div>
                <h3>{{ number_format($total) }}/1,00000</h3>
            </div>

            <!-- Himmat Card Batches -->
            <div class="stat-card">
                <h5>HimmatCard Batches</h5>
                <div class="batches">
                    <div><span>Batch 1:</span> <strong class="text-success">{{ number_format($batch_1) }}</strong></div>
                    <div><span>Batch 2:</span> <strong class="text-success">{{ number_format($batch_2) }}</strong></div>
                    <div><span>Batch 3-A:</span> <strong class="text-success">{{ number_format($batch_3) }}</strong></div>
                    <div><span>Batch 3-B:</span> <strong class="text-success">{{ number_format($batch_3B) }}</strong></div>
                </div>
            </div>
        </div>

        <!-- Right: Chart -->
        <div class="chart-box">
            <h5>District-wise Beneficiaries</h5>
            <canvas id="districtChart"></canvas>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    fetch('/district-data')
        .then(r => r.json())
        .then(res => {
            const districts = Object.keys(res.district_data);
            const totals = Object.values(res.district_data);
            new Chart(document.getElementById('districtChart'), {
                type: 'bar',
                data: {
                    labels: districts,
                    datasets: [{
                        data: totals,
                        backgroundColor: 'rgba(54, 162, 235, 0.75)',
                        borderColor: '#1e40af',
                        borderWidth: 1,
                        borderRadius: 5
                    }]
                },
                options: {
                    indexAxis: 'x',
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        datalabels: {
                            anchor: 'end',
                            align: 'end',
                            font: { size: 10, weight: 'bold' },
                            formatter: v => v.toLocaleString()
                        }
                    }
                },
                plugins: [ChartDataLabels]
            });
        })
        .catch(err => console.error('Error:', err));
});
</script>
</body>
</html>