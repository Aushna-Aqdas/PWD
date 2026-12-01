<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Analytics Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.2.0/dist/chartjs-plugin-datalabels.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4361ee;
            --primary-light: #4895ef;
            --secondary: #3f37c9;
            --accent: #7209b7;
            --success: #4cc9f0;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --card-bg: rgba(255, 255, 255, 0.85);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #f0f4ff 0%, #e6e6ff 100%);
            min-height: 100vh;
            color: #334155;
        }

        .dashboard-card {
            background: var(--card-bg);
            backdrop-filter: blur(16px);
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.6);
            transition: all 0.3s ease;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 45px rgba(67, 97, 238, 0.15);
        }

        .nav-button {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(67, 97, 238, 0.3);
        }

        .nav-button:hover {
            background: linear-gradient(135deg, var(--secondary), var(--primary));
            transform: scale(1.05);
            box-shadow: 0 6px 20px rgba(67, 97, 238, 0.4);
        }

        .progress-bar {
            height: 8px;
            border-radius: 10px;
            background: #e2e8f0;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            border-radius: 10px;
            background: linear-gradient(90deg, var(--primary-light), var(--primary));
        }

        .batch-badge {
            background: linear-gradient(135deg, rgba(67, 97, 238, 0.1), rgba(63, 55, 201, 0.08));
            border: 1px solid rgba(76, 201, 240, 0.2);
            transition: all 0.3s ease;
            border-radius: 16px;
        }

        .batch-badge:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(76, 201, 240, 0.15);
            background: linear-gradient(135deg, rgba(67, 97, 238, 0.15), rgba(63, 55, 201, 0.12));
        }

        .question-slide {
            animation: fadeIn 0.5s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .chart-container.pie {
            max-width: 400px;
            max-height: 400px;
            margin: 0 auto;
            padding: 10px;
            background: rgba(255, 255, 255, 0.7);
            border-radius: 50%;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
        }

        .icon-gradient {
            background: linear-gradient(135deg, var(--primary), var(--success));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .district-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        .district-table th {
            background: linear-gradient(135deg, rgba(67, 97, 238, 0.1), rgba(63, 55, 201, 0.08));
            padding: 14px 16px;
            text-align: left;
            font-weight: 600;
            color: #334155;
            border-bottom: 2px solid rgba(76, 201, 240, 0.3);
            position: sticky;
            top: 0;
        }

        .district-table td {
            padding: 14px 16px;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        .district-table tr:last-child td {
            border-bottom: none;
        }

        .district-table tr:hover {
            background-color: rgba(76, 201, 240, 0.05);
            transform: scale(1.01);
            transition: transform 0.2s ease;
        }

        .district-table-container {
            max-height: 400px;
            overflow-y: auto;
            border-radius: 12px;
        }

        .district-count {
            font-weight: 700;
            color: var(--primary);
            background: rgba(67, 97, 238, 0.1);
            padding: 4px 12px;
            border-radius: 20px;
            display: inline-block;
        }

        .stats-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 700;
        }

        .response-badge {
            background: linear-gradient(135deg, var(--primary-light), var(--primary));
            color: white;
            border-radius: 20px;
            padding: 4px 12px;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .section-title {
            position: relative;
            padding-left: 1.5rem;
        }

        .section-title::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            height: 24px;
            width: 6px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 10px;
        }

        @media (max-width: 768px) {
            .chart-container.pie {
                max-width: 320px;
                max-height: 320px;
            }

            .flex-col-reverse {
                flex-direction: column-reverse;
            }
        }

        /* Custom scrollbar */
        .district-table-container::-webkit-scrollbar {
            width: 8px;
        }

        .district-table-container::-webkit-scrollbar-track {
            background: rgba(67, 97, 238, 0.05);
            border-radius: 10px;
        }

        .district-table-container::-webkit-scrollbar-thumb {
            background: rgba(67, 97, 238, 0.2);
            border-radius: 10px;
        }

        .district-table-container::-webkit-scrollbar-thumb:hover {
            background: rgba(67, 97, 238, 0.4);
        }

        /* Animation for cards */
        @keyframes cardEntrance {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-card {
            animation: cardEntrance 0.6s ease-out;
        }

        /* Gradient background elements */
        .gradient-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 300px;
            background: linear-gradient(135deg, var(--primary-light) 0%, var(--accent) 100%);
            opacity: 0.05;
            z-index: -1;
            border-radius: 0 0 50% 50%;
        }
    </style>
</head>
<body class="py-8 px-4 relative">
    <div class="gradient-bg"></div>
    <div class="max-w-7xl mx-auto relative z-10">
        <!-- Header -->
        <div class="flex flex-col md:flex-row justify-between items-center mb-8 animate-card">
            <div>
                <h1 class="text-4xl font-bold text-slate-800">Feedback Analytics Dashboard</h1>
                <p class="text-slate-600 mt-2">Comprehensive insights from participant feedback</p>
            </div>
            <button id="exportButton" class="mt-4 md:mt-0 nav-button text-white rounded-xl px-6 py-3 flex items-center shadow-lg">
                <i class="fas fa-file-export mr-2"></i>
                Export to Excel
            </button>
        </div>

        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Left Column - District Statistics Table -->
            <div class="lg:w-2/5">
                <div class="dashboard-card p-6 mb-8 animate-card" style="animation-delay: 0.1s;">
                    <h2 class="text-xl font-semibold text-slate-800 mb-4 flex items-center section-title">
                        <i class="fas fa-map-marker-alt text-purple-500 mr-3"></i>
                        Feedback by District
                    </h2>

                    @if(empty($districtStats))
                        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 text-yellow-800 rounded-md">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            No district data available
                        </div>
                    @else
                        <div class="district-table-container">
                            <table class="district-table">
                                <thead>
                                    <tr>
                                        <th>District</th>
                                        <th class="text-right">Responses</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($districtStats as $district)
                                        <tr class="transition-all duration-200 hover:bg-indigo-50">
                                            <td class="font-medium">{{ $district->name }}</td>
                                            <td class="text-right"><span class="district-count">{{ $district->count }}</span></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>

                <!-- Batch Statistics -->
                <div class="dashboard-card p-6 animate-card" style="animation-delay: 0.2s;">
                    <h2 class="text-xl font-semibold text-slate-800 mb-4 flex items-center section-title">
                        <i class="fas fa-layer-group text-blue-500 mr-3"></i>
                        Feedback by Batch
                    </h2>

                    @if(empty($batchStats))
                        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 text-yellow-800 rounded-md">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            No batch data available
                        </div>
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">
                            @foreach($batchStats as $batch)
                                <div class="batch-badge p-4 rounded-lg flex flex-col justify-between">
                                    <span class="text-lg font-bold text-slate-800">Batch {{ $batch->batch_no }}</span>
                                    <div class="mt-2 flex items-center justify-between">
                                        <span class="text-2xl font-bold text-blue-600">{{ $batch->count }}</span>
                                        <span class="response-badge">responses</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right Column - Question Analytics -->
            <div class="lg:w-3/5">
                <div class="dashboard-card p-6 animate-card" style="animation-delay: 0.3s;">
                    <div class="flex justify-between items-center mb-6">
                        <h2 class="text-xl font-semibold text-slate-800 flex items-center section-title">
                            <i class="fas fa-chart-pie text-blue-500 mr-3"></i>
                            Question Analytics
                        </h2>
                        <div class="flex items-center space-x-2 bg-indigo-50 px-4 py-2 rounded-full">
                            <span class="text-sm text-slate-500">Question</span>
                            <span id="currentQuestion" class="text-lg font-bold text-blue-600">1/{{ count($feedbackStats) }}</span>
                        </div>
                    </div>

                    @if (empty($feedbackStats))
                        <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4 text-yellow-800 rounded-md">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            No feedback data available.
                        </div>
                    @else
                        <div class="relative">
                            <!-- Carousel Content -->
                            <div id="carouselContent">
                                @foreach ($feedbackStats as $questionKey => $stats)
                                    <div class="question-slide hidden" data-question="{{ $questionKey }}">
                                        <div class="flex flex-col lg:flex-row gap-8 items-start">
                                            <!-- Text Summary -->
                                            <div class="lg:w-1/2 w-full">
                                                <h3 class="text-xl font-semibold text-slate-800 mb-4 flex items-center">
                                                    <i class="fas fa-question-circle text-blue-500 mr-2"></i>
                                                    Q{{ $loop->index + 1 }}: {{ $stats['question'] }}
                                                </h3>

                                                <div class="bg-slate-50 p-4 rounded-xl mb-6">
                                                    <div class="flex justify-between items-center mb-2">
                                                        <span class="text-slate-700 font-medium">Total Responses</span>
                                                        <span class="text-lg font-bold text-blue-600">{{ number_format(array_sum($stats['counts'])) }}</span>
                                                    </div>
                                                    <div class="progress-bar">
                                                        <div class="progress-fill" style="width: 100%"></div>
                                                    </div>
                                                </div>

                                                <div class="space-y-4">
                                                    @php
                                                        $total = array_sum($stats['counts']);
                                                    @endphp
                                                    @foreach ($stats['labels'] as $i => $label)
                                                        <div class="bg-slate-50 p-4 rounded-xl transition-all hover:bg-indigo-50">
                                                            <div class="flex justify-between items-center mb-2">
                                                                <span class="text-slate-700">{{ $label }}</span>
                                                                <span class="font-bold text-slate-800">{{ number_format($stats['counts'][$i]) }}
                                                                    <span class="text-sm text-slate-500">({{ $total > 0 ? number_format(($stats['counts'][$i] / $total) * 100, 1) : 0 }}%)</span>
                                                                </span>
                                                            </div>
                                                            <div class="progress-bar">
                                                                <div class="progress-fill" style="width: {{ $total > 0 ? ($stats['counts'][$i] / $total) * 100 : 0 }}%"></div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>

                                            <!-- Pie Chart -->
                                            <div class="lg:w-1/2 w-full">
                                                <div>
                                                    <canvas id="feedbackPieChart{{ $questionKey }}"></canvas>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Navigation -->
                            <div class="flex justify-center mt-8 space-x-4">
                                <button id="prevQuestion" class="nav-button text-white rounded-xl px-5 py-3 flex items-center shadow-md" disabled>
                                    <i class="fas fa-chevron-left mr-2"></i> Previous
                                </button>
                                <button id="nextQuestion" class="nav-button text-white rounded-xl px-5 py-3 flex items-center shadow-md">
                                    Next <i class="fas fa-chevron-right ml-2"></i>
                                </button>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const feedbackStats = @json($feedbackStats);
            const feedbackLabels = @json($feedbackLabels);
            const batchStats = @json($batchStats);
            const districtStats = @json($districtStats);
            const questions = @json(array_keys($feedbackStats));
            const colors = [
                'rgba(67, 97, 238, 0.8)',  // Blue
                'rgba(114, 9, 183, 0.8)',  // Purple
                'rgba(76, 201, 240, 0.8)', // Teal
                'rgba(105, 179, 76, 0.8)', // Green
                'rgba(247, 186, 30, 0.8)', // Yellow
                'rgba(242, 100, 48, 0.8)', // Orange
                'rgba(237, 88, 157, 0.8)', // Pink
                'rgba(72, 187, 120, 0.8)', // Mint
                'rgba(77, 171, 207, 0.8)'  // Light blue
            ];
            let currentIndex = 0;
            const slides = document.querySelectorAll('.question-slide');
            const prevButton = document.getElementById('prevQuestion');
            const nextButton = document.getElementById('nextQuestion');
            const exportButton = document.getElementById('exportButton');
            const currentQuestionElement = document.getElementById('currentQuestion');
            let charts = {};

            // Initialize or Update Pie Chart for Current Question
            function renderChart(index) {
                const question = questions[index];
                slides.forEach((slide, i) => {
                    slide.classList.toggle('hidden', i !== index);
                });

                // Update current question indicator
                currentQuestionElement.textContent = `${index + 1}/${questions.length}`;

                // Destroy previous chart to prevent memory leaks
                if (charts[question]) {
                    charts[question]?.destroy();
                }

                // Pie Chart
                const ctxPie = document.getElementById('feedbackPieChart' + question);
                if (ctxPie) {
                    charts[question] = new Chart(ctxPie.getContext('2d'), {
                        type: 'pie',
                        data: {
                            labels: feedbackLabels[question],
                            datasets: [{
                                data: feedbackStats[question].counts,
                                backgroundColor: colors.slice(0, feedbackLabels[question].length),
                                borderWidth: 2,
                                borderColor: '#ffffff',
                                hoverOffset: 12
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: {
                                    position: 'bottom',
                                    labels: {
                                        font: { size: 13, family: 'Inter, sans-serif', weight: '500' },
                                        color: '#334155',
                                        usePointStyle: true,
                                        padding: 20,
                                        boxWidth: 8
                                    }
                                },
                                tooltip: {
                                    backgroundColor: 'rgba(30, 41, 59, 0.95)',
                                    titleFont: { size: 15, family: 'Inter', weight: '600' },
                                    bodyFont: { size: 13, family: 'Inter' },
                                    padding: 12,
                                    cornerRadius: 8,
                                    boxWidth: 10,
                                    callbacks: {
                                        label: function(context) {
                                            const label = context.label || '';
                                            const value = context.parsed || 0;
                                            const total = context.dataset.data.reduce((sum, val) => sum + val, 0);
                                            const percentage = total > 0 ? ((value / total) * 100).toFixed(1) : 0;
                                            return `${label}: ${value} (${percentage}%)`;
                                        }
                                    }
                                },
                                datalabels: {
                                    display: false
                                }
                            },
                            animation: {
                                duration: 1200,
                                easing: 'easeOutQuart'
                            },
                            elements: {
                                arc: {
                                    borderRadius: 6
                                }
                            }
                        },
                        plugins: [ChartDataLabels]
                    });
                }
            }

            // Navigation Logic
            function updateCarousel() {
                renderChart(currentIndex);
                prevButton.disabled = currentIndex === 0;
                nextButton.disabled = currentIndex === questions.length - 1;
            }

            // Export to Excel
            function exportToExcel() {
                const data = [];

                // Add batch statistics
                data.push(['BATCH STATISTICS', '', '', '']);
                data.push(['Batch Number', 'Response Count', '', '']);

                batchStats.forEach(batch => {
                    data.push([`Batch ${batch.batch_no}`, batch.count, '', '']);
                });

                data.push(['', '', '', '']); // Empty row
                data.push(['', '', '', '']); // Empty row

                // Add district statistics
                data.push(['DISTRICT STATISTICS', '', '', '']);
                data.push(['District Name', 'Response Count', '', '']);

                districtStats.forEach(district => {
                    data.push([district.name, district.count, '', '']);
                });

                data.push(['', '', '', '']); // Empty row
                data.push(['', '', '', '']); // Empty row

                // Add question statistics
                data.push(['QUESTION STATISTICS', '', '', '']);
                data.push(['Question', 'Answer', 'Count', 'Percentage']);

                // Iterate through each question
                Object.keys(feedbackStats).forEach((questionKey, index) => {
                    const stats = feedbackStats[questionKey];
                    const labels = feedbackLabels[questionKey];
                    const total = stats.counts.reduce((sum, val) => sum + val, 0);

                    // Add question as a header row
                    data.push([`Q${index + 1}: ${stats.question}`, '', '', '']);

                    // Add answer data
                    labels.forEach((label, i) => {
                        const count = stats.counts[i];
                        const percentage = total > 0 ? ((count / total) * 100).toFixed(1) : 0;
                        data.push(['', label, count, `${percentage}%`]);
                    });

                    // Add empty row between questions
                    data.push(['', '', '', '']);
                });

                // Create worksheet and workbook
                const ws = XLSX.utils.aoa_to_sheet(data);
                const wb = XLSX.utils.book_new();
                XLSX.utils.book_append_sheet(wb, ws, 'Feedback Stats');

                // Auto-size columns (approximate)
                ws['!cols'] = [
                    { wch: 60 }, // Question column
                    { wch: 25 }, // Answer column
                    { wch: 12 }, // Count column
                    { wch: 12 }  // Percentage column
                ];

                // Download the Excel file
                XLSX.writeFile(wb, 'feedback_statistics.xlsx');
            }

            // Event Listeners
            prevButton.addEventListener('click', () => {
                if (currentIndex > 0) {
                    currentIndex--;
                    updateCarousel();
                }
            });

            nextButton.addEventListener('click', () => {
                if (currentIndex < questions.length - 1) {
                    currentIndex++;
                    updateCarousel();
                }
            });

            exportButton.addEventListener('click', exportToExcel);

            // Initialize first question
            if (questions.length > 0) {
                updateCarousel();
            }
        });
    </script>
</body>
</html>
