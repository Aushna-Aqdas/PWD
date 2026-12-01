<?php
header('X-Frame-Options: ALLOW-FROM https://swd.punjab.gov.pk/');
header("Content-Security-Policy: frame-ancestors 'self' https://swd.punjab.gov.pk/;");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PWD Analytics Dashboard</title>

    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Chart.js Plugin: Data Labels (used to hide pie labels cleanly) -->
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>

    <style>
        /* Card shadow */
        .card-shadow {
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            transition: transform 0.2s ease-in-out;
        }

        .card-shadow:hover {
            transform: translateY(-4px);
        }

        /* Gradient accent border */
        .gradient-top {
            height: 4px;
            border-radius: 12px 12px 0 0;
            background: linear-gradient(90deg, #0E3E65, #1A4C73);
        }

        /* Unified font & smooth text */
        body {
            font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
        }
html, body {
  height: auto;
  min-height: 100vh;
}

.dashboard-container {
  min-height: 80vh; /* reduce main area height */
  padding: 1.5rem 0;
}

    </style>
</head>

<body class="bg-gradient-to-br from-[#0E3E65] via-[#1A4C73] to-[#0E3E65] min-h-screen p-6 text-gray-800">

    <div class="max-w-7xl mx-auto">

        <!-- Header -->
        <header class="text-center mb-10">
            <h1 class="text-3xl md:text-4xl font-extrabold text-white drop-shadow-lg">
                PWD Analytics Dashboard
            </h1>
            <p class="text-blue-100 mt-2 md:text-lg">
                Comprehensive overview of Persons with Disabilities data
            </p>
        </header>

        <!-- Dashboard Cards -->
        <div class="grid md:grid-cols-3 gap-6">

            <!-- Certification Status -->
            <div class="bg-white rounded-xl card-shadow overflow-hidden">
                <div class="gradient-top"></div>
                <div class="p-5">
                    <div class="flex justify-between items-center mb-4">
                        <div class="flex items-center gap-2">
                            <i class="bi bi-patch-check-fill text-[#0E3E65] text-2xl"></i>
                            <h3 class="font-semibold text-gray-700">Certification Status</h3>
                        </div>
                        <span class="bg-[#0E3E65] text-white font-bold px-4 py-1 rounded-full shadow hidden" id="certTotal">0</span>
                    </div>
                    <div class="h-52">
                        <canvas id="certifiedPie"></canvas>
                    </div>
                    <div class="mt-4 space-y-2">
                        <div class="flex justify-between border-b border-gray-200 pb-1">
                            <span class="font-medium">Certified</span>
                            <span class="font-bold text-[#0E3E65]" id="certifiedCount">0</span>
                        </div>
                        <div class="flex justify-between border-b border-gray-200 pb-1">
                            <span class="font-medium">Non-Certified</span>
                            <span class="font-bold text-[#0E3E65]" id="nonCertifiedCount">0</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Gender Distribution -->
            <div class="bg-white rounded-xl card-shadow overflow-hidden">
                <div class="gradient-top"></div>
                <div class="p-5">
                    <div class="flex justify-between items-center mb-4">
                        <div class="flex items-center gap-2">
                            <i class="bi bi-gender-ambiguous text-[#1A4C73] text-2xl"></i>
                            <h3 class="font-semibold text-gray-700">Gender Distribution</h3>
                        </div>
                        <span class="bg-[#1A4C73] text-white font-bold px-4 py-1 rounded-full shadow hidden" id="genderTotal">0</span>
                    </div>
                    <div class="h-52">
                        <canvas id="genderPie"></canvas>
                    </div>
                    <div class="mt-4 space-y-2">
                        <div class="flex justify-between border-b border-gray-200 pb-1">
                            <span class="font-medium">Male</span>
                            <span class="font-bold text-[#1A4C73]" id="maleCount">0</span>
                        </div>
                        <div class="flex justify-between border-b border-gray-200 pb-1">
                            <span class="font-medium">Female</span>
                            <span class="font-bold text-[#1A4C73]" id="femaleCount">0</span>
                        </div>
                        <div class="flex justify-between border-b border-gray-200 pb-1">
                            <span class="font-medium">Transgender</span>
                            <span class="font-bold text-[#1A4C73]" id="transCount">0</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Work Status -->
            <div class="bg-white rounded-xl card-shadow overflow-hidden">
                <div class="gradient-top"></div>
                <div class="p-5">
                    <div class="flex justify-between items-center mb-4">
                        <div class="flex items-center gap-2">
                            <i class="bi bi-briefcase-fill text-[#0E3E65] text-2xl"></i>
                            <h3 class="font-semibold text-gray-700">Work Status Overview</h3>
                        </div>
                        <span class="bg-[#0E3E65] text-white font-bold px-4 py-1 rounded-full shadow hidden" id="workTotal">0</span>
                    </div>
                    <div class="h-52">
                        <canvas id="workPie"></canvas>
                    </div>
                    <div class="mt-4 space-y-2">
                        <div class="flex justify-between border-b border-gray-200 pb-1">
                            <span class="font-medium">Fit to Work</span>
                            <span class="font-bold text-[#0E3E65]" id="fitCount">0</span>
                        </div>
                        <div class="flex justify-between border-b border-gray-200 pb-1">
                            <span class="font-medium">Not Fit</span>
                            <span class="font-bold text-[#0E3E65]" id="notFitCount">0</span>
                        </div>
                        <div class="flex justify-between border-b border-gray-200 pb-1">
                            <span class="font-medium">Not Defined</span>
                            <span class="font-bold text-[#0E3E65]" id="undefinedCount">0</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

    </div>

    <!-- Chart.js Script -->
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const colors = {
                certification: ['#0E3E65', '#FF6384'],
                gender: ['#1A4C73', '#FF6384', '#FFCE56'],
                work: ['#1A4C73', '#F44336', '#9E9E9E']
            };

            const chartConfig = {
                type: 'pie',
                plugins: [ChartDataLabels],
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                font: { size: 11, family: "'Inter'", weight: '500' },
                                padding: 12,
                                usePointStyle: true,
                                pointStyle: 'circle',
                                color: '#374151'
                            }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(14, 62, 101, 0.95)',
                            titleColor: '#fff',
                            bodyColor: '#fff',
                            borderColor: '#1A4C73',
                            borderWidth: 1,
                            padding: 10,
                            callbacks: {
                                label: ctx => {
                                    const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                    const percentage = ((ctx.raw / total) * 100).toFixed(1);
                                    return `${ctx.label}: ${ctx.raw} (${percentage}%)`;
                                }
                            }
                        },
                        // 🔹 Hide any automatic data labels
                        datalabels: {
                            display: false
                        }
                    }
                }
            };

            // DATA FROM CONTROLLER
            const certData = @json($certifiedData['data']);
            const genderData = @json($genderChart['data']);
            const workData = @json($workChart['data']);

            const certLabels = @json($certifiedData['labels']);
            const genderLabels = @json($genderChart['labels']);
            const workLabels = @json($workChart['labels']);

            // Update counts
            document.getElementById('certifiedCount').textContent = certData[0];
            document.getElementById('nonCertifiedCount').textContent = certData[1];
            document.getElementById('maleCount').textContent = genderData[0];
            document.getElementById('femaleCount').textContent = genderData[1];
            document.getElementById('transCount').textContent = genderData[2];
            document.getElementById('fitCount').textContent = workData[0];
            document.getElementById('notFitCount').textContent = workData[1];
            document.getElementById('undefinedCount').textContent = workData[2];

            // Render Charts
            new Chart(document.getElementById('certifiedPie'), {
                ...chartConfig,
                data: {
                    labels: certLabels,
                    datasets: [{
                        data: certData,
                        backgroundColor: colors.certification,
                        borderWidth: 2,
                        borderColor: '#fff',
                        hoverOffset: 6
                    }]
                }
            });

            new Chart(document.getElementById('genderPie'), {
                ...chartConfig,
                data: {
                    labels: genderLabels,
                    datasets: [{
                        data: genderData,
                        backgroundColor: colors.gender,
                        borderWidth: 2,
                        borderColor: '#fff',
                        hoverOffset: 6
                    }]
                }
            });

            new Chart(document.getElementById('workPie'), {
                ...chartConfig,
                data: {
                    labels: workLabels,
                    datasets: [{
                        data: workData,
                        backgroundColor: colors.work,
                        borderWidth: 2,
                        borderColor: '#fff',
                        hoverOffset: 6
                    }]
                }
            });
        });
    </script>
</body>

</html>
