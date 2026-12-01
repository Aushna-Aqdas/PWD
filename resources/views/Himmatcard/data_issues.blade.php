@extends('layouts.app')

@section('content')
<div class="container-fluid" style="margin-top: 60px; width: 100%;">
    <div class="row">
    <div class="col-12 text-end px-4 pt-3">
        <a href="{{ route('issues.export') }}">
            <button class="btn btn-success" style="border-radius: 8px; padding: 8px 16px; font-weight: bold;">
                📥 Download Excel
            </button>
        </a>
    </div>
</div>

    <div class="card rounded-0" id="piecards" style="border: 1px solid black; 
        box-shadow: rgba(0, 0, 0, 0.5) 0px 0px 8px 0px; border-radius: 10px; 
        background: rgba(255, 255, 255, 0.624); width: 100%; display: flex; flex-direction: row; justify-content: center; align-items: center;">

        <div class="card-body" style="display: flex; justify-content: center; align-items: center; width: 100%; gap: 20px;"> 
            <div class="col-md-6 col-sm-12 col-lg-6" style="padding: 5px; width: 35%;">
                <div class="card card-success m-1" style="background: #edeeee; width: 100%;">
                    <div class="card-header text-white" style="background-color: #548dbc; 
                        padding: 20px 15px; height: 100px; font-size: 20px; text-align: center; width: 100%;">
                        <h3 class="card-title">Data Issues with HC</h3>
                        <h5 id="totalCount" style="color: #fff; margin-top: 5px;"></h5> 
                    </div>
                    <div class="card-body d-flex justify-content-center align-items-center">
                        <div style="width: 100%; max-width: 650px; height: 350px;"> 
                            <canvas id="pieChart"></canvas>
                        </div>
                    </div>
                    <div class="card-footer text-center">
                        <button id="downloadPie" class="btn btn-primary mt-3">Download Pie Chart</button>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-sm-12 col-lg-6" style="padding: 5px; width: 35%;">
                <div class="card card-success m-1" style="background: #edeeee; width: 100%;">
                    <div class="card-header text-white" style="background-color: #548dbc; 
                        padding: 20px 15px; height: 100px; font-size: 20px; text-align: center; width: 100%;">
                        <h3 class="card-title">Data Issues Chart</h3>
                        <h5 id="totalCountBar" style="color: #fff; margin-top: 5px;"></h5>
                    </div>
                    <div class="card-body d-flex justify-content-center align-items-center">
                        <div style="width: 100%; max-width: 650px; height: 350px;"> 
                            <canvas id="barChart"></canvas>
                        </div>
                    </div>
                    <div class="card-footer text-center">
                        <button id="downloadBar" class="btn btn-success mt-3">Download Bar Chart</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        fetch("{{ url('/director/himmatcard/data-issues-chart') }}")
            .then(response => response.json())
            .then(data => {
                let labels = data.chartData.map(item => item.bvs_status_name);
                let counts = data.chartData.map(item => item.account_count);
                let colorPalette = [
                    "#FF6384", "#36A2EB", "#FFCE56", "#4CAF50", "#FF9800",
                    "#8E44AD", "#E74C3C", "#2ECC71", "#3498DB", "#F1C40F",
                    "#1ABC9C", "#D35400"
                ];
                
                let ctxPie = document.getElementById("pieChart").getContext("2d");
                const pieChart = new Chart(ctxPie, {
                    type: "pie",
                    data: {
                        labels: labels,
                        datasets: [{
                            data: counts,
                            backgroundColor: colorPalette
                        }]
                    },
                    options: { responsive: true, maintainAspectRatio: false }
                });

                let ctxBar = document.getElementById("barChart").getContext("2d");
                const barChart = new Chart(ctxBar, {
                    type: "bar",
                    data: {
                        labels: labels,
                        datasets: [{
                            label: "Data Issues",
                            data: counts,
                            backgroundColor: colorPalette,
                            borderColor: colorPalette,
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: { y: { beginAtZero: true } },
                        plugins: {
                            datalabels: {
                                color: function (context) {
                                    return colorPalette[context.dataIndex];
                                },
                                font: {
                                    weight: 'bold',
                                    size: 14
                                },
                                formatter: function (value) {
                                    return value;
                                },
                                anchor: 'end',
                                align: 'top'
                            }
                        }
                    },
                    plugins: [ChartDataLabels]
                });

                document.getElementById('totalCount').innerText = `Total Issues: ${data.totalCount}`;
                document.getElementById('totalCountBar').innerText = `Total Issues: ${data.totalCount}`;
            });
    });
</script>
@endsection
