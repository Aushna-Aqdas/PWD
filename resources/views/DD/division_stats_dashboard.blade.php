{{-- <x-app-layout>
    <x-slot name="header"></x-slot>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @section('content')
        <head>
            <meta charset="UTF-8">
            <meta http-equiv="X-UA-Compatible" content="IE=edge">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Divisional Director - Stats Dashboard</title>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        </head>

        <style>
            :root {
                --primary-color: #007bff;
                --secondary-color: #6c757d;
                --tile-bg: #ffffff;
                --shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
                --text-white: #ffffff;
                --text-dark: #2c3e50;
            }

            body {
                background: linear-gradient(135deg, #4a7bcb 0%, #2a498a 100%);
                min-height: 100vh;
                font-family: 'Segoe UI', Arial, sans-serif;
                margin: 0;
                padding: 0;
                color: var(--text-dark);
            }

            .app-layout-container {
                min-height: 100vh;
                display: flex;
                flex-direction: column;
            }

            .container {
                width: 90%;
                max-width: 1400px;
                padding: 60px 20px;
                text-align: center;
                margin: 0 auto;
                flex-grow: 1;
            }

            h1 {
                font-size: 48px;
                font-weight: 700;
                color: #0E3E65;
                margin-bottom: 50px;
                letter-spacing: 1px;
                text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
            }

            .grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 30px;
                justify-content: center;
                margin-bottom: 60px;
            }

            .tile {
                background: linear-gradient(145deg, #ffffff, #e6f0fa);
                border-radius: 15px;
                padding: 25px;
                transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
                box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
                display: flex;
                flex-direction: column;
                align-items: center;
                height: 140px;
                color: inherit;
                position: relative;
                overflow: hidden;
                border-left: 4px solid var(--primary-color);
            }

            .tile:hover {
                transform: translateY(-8px);
                box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
                border-left: 4px solid #0056b3;
            }

            .tile i {
                font-size: 30px;
                margin-bottom: 15px;
                color: var(--primary-color);
                transition: transform 0.3s ease;
            }

            .tile:hover i {
                transform: scale(1.15);
            }

            .tile h4,
            .tile h2 {
                margin: 5px 0;
                font-size: 18px;
                font-weight: 600;
                color: var(--primary-color);
            }

            .tile p {
                font-size: 16px;
                font-weight: 500;
                color: var(--text-dark);
                margin: 0;
            }

            .charts-section {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
                gap: 40px;
                justify-content: center;
                margin-top: 60px;
                margin-bottom: 60px;
            }

            .chart-container {
                background: linear-gradient(145deg, #ffffff, #e6f0fa);
                border-radius: 15px;
                padding: 25px;
                box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
                width: 100%;
                max-width: 400px;
                border: 1px solid #e0e0e0;
                margin: 0 auto;
            }

            .bar-chart-container {
                background: linear-gradient(145deg, #ffffff, #e6f0fa);
                border-radius: 15px;
                padding: 25px;
                box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
                width: 100%;
                border: 1px solid #e0e0e0;
                margin: 0 auto;
            }

            .chart-container h3,
            .bar-chart-container h3 {
                font-size: 22px;
                color: #0E3E65;
                margin-bottom: 20px;
                text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
            }

            #applicationBarChart {
                width: 100% !important;
                max-height: 300px;
                height: auto !important;
            }

            canvas {
                max-width: 100%;
            }

            .footer {
                background: linear-gradient(to right, #e9ecef, #f8f9fa);
                padding: 20px;
                width: 100%;
                display: flex;
                justify-content: center;
                align-items: center;
                gap: 15px;
                direction: rtl;
                margin-top: auto;
                box-shadow: 0 -4px 10px rgba(0, 0, 0, 0.1);
            }

            @media (max-width: 768px) {
                .grid {
                    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                }

                .charts-section {
                    grid-template-columns: 1fr;
                }

                .chart-container,
                .bar-chart-container {
                    max-width: 100%;
                }
            }
        </style>

        <body>
            <div class="app-layout-container d-flex flex-column min-vh-100">
                <div class="container">
                    <h1>Divisional Director Stats Dashboard</h1>

                    @if (Route::has('login'))
                        @auth
                            @if (auth()->user()->hasRole('divisionaldirector'))
                                <!-- Grid of Stats Tiles -->
                                <div class="grid">
                                    <div class="tile">
                                        <i class="fas fa-chart-line"></i>
                                        <h4>Total Applications</h4>
                                        <p>{{ $submittedCount }}</p>
                                    </div>
                                    <div class="tile">
                                        <i class="fas fa-check-circle"></i>
                                        <h4>Verified Applications</h4>
                                        <p>{{ $verifiedCount }}</p>
                                    </div>
                                    <div class="tile">
                                        <i class="fas fa-thumbs-up"></i>
                                        <h2>DD Approval</h2>
                                        <p>{{ $ddApprovalCount }}</p>
                                    </div>
                                    <div class="tile">
                                        <i class="fa fa-users" aria-hidden="true"></i>
                                        <h2>NAC Approved</h2>
                                        <p>{{ $nacApprovedCount }}</p>
                                    </div>
                                    <div class="tile">
                                        <i class="fas fa-users-cog"></i>
                                        <h2>SC Approved</h2>
                                        <p>{{ $scrtyApprovedCount }}</p>
                                    </div>
                                    <div class="tile">
                                        <i class="fas fa-dove"></i>
                                        <h2>DWRU Approved</h2>
                                        <p>{{ $dwruApprovedCount }}</p>
                                    </div>
                                    <div class="tile">
                                        <i class="fas fa-user-check"></i>
                                        <h4>Director (CRPD)</h4>
                                        <p>{{ $directorForwardedCount }}</p>
                                    </div>
                                    <div class="tile">
                                        <i class="fas fa-handshake"></i>
                                        <h4>Device Handover</h4>
                                        <p>{{ $deviceHandoverCount }}</p>
                                    </div>
                                </div>

                                <!-- Charts Section -->
                                <div class="charts-section">
                                    <!-- NAC Pie Chart -->
                                    <div class="chart-container">
                                        <h3>NAC Status Distribution</h3>
                                        <canvas id="nacPieChart"></canvas>
                                    </div>
                                    <!-- SC Pie Chart -->
                                    <div class="chart-container">
                                        <h3>SC Status Distribution</h3>
                                        <canvas id="scrtyPieChart"></canvas>
                                    </div>
                                    <!-- DWRU Pie Chart -->
                                    <div class="chart-container">
                                        <h3>DWRU Status Distribution</h3>
                                        <canvas id="dwruPieChart"></canvas>
                                    </div>
                                </div>
                                <!-- Bar Chart -->
                                <div class="bar-chart-container">
                                    <h3>Application Stats Comparison</h3>
                                    <canvas id="applicationBarChart"></canvas>
                                </div>
                            @else
                                <h3 class="text-center">
                                    You have no access for this dashboard
                                </h3>
                            @endif
                        @endauth
                    @endif
                </div>

                <!-- Footer -->
                <div class="footer box d-flex justify-content-center align-items-center">
                    <img style="width: 50px;" src="{!! asset('images/images/PITBLOGO.png') !!}" />
                    <small style="margin-top: 15px; display: block;"><b>A Project of Government of Punjab</b></small>
                    <img style="width: 60px;" src="{!! asset('images/images/swd.png') !!}" />
                </div>
            </div>

            <script>
                // NAC Pie Chart
                const nacCtx = document.getElementById('nacPieChart').getContext('2d');
                const nacPieChart = new Chart(nacCtx, {
                    type: 'pie',
                    data: {
                        labels: ['Accept', 'Reject', 'Absent', 'Referred'],
                        datasets: [{
                            label: 'NAC Status',
                            data: [
                                {{ $nacStatuses['Accept'] ?? 0 }},
                                {{ $nacStatuses['Reject'] ?? 0 }},
                                {{ $nacStatuses['Absent'] ?? 0 }},
                                {{ $nacStatuses['Referred'] ?? 0 }}
                            ],
                            backgroundColor: [
                                '#007bff',
                                '#dc3545',
                                '#6c757d',
                                '#28a745'
                            ],
                            hoverOffset: 10
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    font: {
                                        size: 14
                                    }
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(tooltipItem) {
                                        return `${tooltipItem.label}: ${tooltipItem.raw}`;
                                    }
                                }
                            }
                        }
                    }
                });

                // SC Pie Chart
                const scrtyCtx = document.getElementById('scrtyPieChart').getContext('2d');
                const scrtyPieChart = new Chart(scrtyCtx, {
                    type: 'pie',
                    data: {
                        labels: ['Accept', 'Reject', 'Absent'],
                        datasets: [{
                            label: 'SC Status',
                            data: [
                                {{ $scrtyStatuses['Accept'] ?? 0 }},
                                {{ $scrtyStatuses['Reject'] ?? 0 }},
                                {{ $scrtyStatuses['Absent'] ?? 0 }}
                            ],
                            backgroundColor: [
                                '#007bff',
                                '#dc3545',
                                '#6c757d'
                            ],
                            hoverOffset: 10
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    font: {
                                        size: 14
                                    }
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(tooltipItem) {
                                        return `${tooltipItem.label}: ${tooltipItem.raw}`;
                                    }
                                }
                            }
                        }
                    }
                });

                // DWRU Pie Chart
                const dwruCtx = document.getElementById('dwruPieChart').getContext('2d');
                const dwruPieChart = new Chart(dwruCtx, {
                    type: 'pie',
                    data: {
                        labels: ['Accept', 'Reject', 'Absent'],
                        datasets: [{
                            label: 'DWRU Status',
                            data: [
                                {{ $dwruStatuses['Accept'] ?? 0 }},
                                {{ $dwruStatuses['Reject'] ?? 0 }},
                                {{ $dwruStatuses['Absent'] ?? 0 }}
                            ],
                            backgroundColor: [
                                '#007bff',
                                '#dc3545',
                                '#6c757d'
                            ],
                            hoverOffset: 10
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    font: {
                                        size: 14
                                    }
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(tooltipItem) {
                                        return `${tooltipItem.label}: ${tooltipItem.raw}`;
                                    }
                                }
                            }
                        }
                    }
                });

                // Bar Chart for Application Stats Comparison
                const barCtx = document.getElementById('applicationBarChart').getContext('2d');
                const barChart = new Chart(barCtx, {
                    type: 'bar',
                    data: {
                        labels: [
                            'Total',
                            'Verified',
                            'DD Approval',
                            'NAC',
                            'SC',
                            'DWRU',
                            'Director',
                            'Handover'
                        ],
                        datasets: [{
                            label: 'Number of Applications',
                            data: [
                                {{ $submittedCount }},
                                {{ $verifiedCount }},
                                {{ $ddApprovalCount }},
                                {{ $nacApprovedCount }},
                                {{ $scrtyApprovedCount }},
                                {{ $dwruApprovedCount }},
                                {{ $directorForwardedCount }},
                                {{ $deviceHandoverCount }}
                            ],
                            backgroundColor: [
                                '#007bff',
                                '#28a745',
                                '#fd7e14',
                                '#dc3545',
                                '#ffc107',
                                '#17a2b8',
                                '#6610f2',
                                '#6c757d'
                            ],
                            borderColor: [
                                '#0056b3',
                                '#1e7e34',
                                '#e06b12',
                                '#c82333',
                                '#e0a800',
                                '#138496',
                                '#520dc2',
                                '#5a6268'
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        aspectRatio: 2.5,
                        scales: {
                            y: {
                                beginAtZero: true,
                                title: {
                                    display: true,
                                    text: 'Number of Applications',
                                    font: {
                                        size: 14
                                    }
                                }
                            },
                            x: {
                                title: {
                                    display: true,
                                    text: 'Application Stages',
                                    font: {
                                        size: 14
                                    }
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(tooltipItem) {
                                        return `${tooltipItem.label}: ${tooltipItem.raw}`;
                                    }
                                }
                            }
                        }
                    }
                });
            </script>
        </body>
    @endsection
</x-app-layout> --}}


<x-app-layout>
    <x-slot name="header"></x-slot>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @section('content')
        <head>
            <meta charset="UTF-8">
            <meta http-equiv="X-UA-Compatible" content="IE=edge">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Divisional Director - Stats Dashboard</title>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        </head>

        <style>
            :root {
                --primary-color: #007bff;
                --secondary-color: #6c757d;
                --tile-bg: #ffffff;
                --shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
                --text-white: #ffffff;
                --text-dark: #2c3e50;
            }

            body {
                background: linear-gradient(135deg, #4a7bcb 0%, #2a498a 100%);
                min-height: 100vh;
                font-family: 'Segoe UI', Arial, sans-serif;
                margin: 0;
                padding: 0;
                color: var(--text-dark);
            }

            .app-layout-container {
                min-height: 100vh;
                display: flex;
                flex-direction: column;
            }

            .container {
                width: 90%;
                max-width: 1400px;
                padding: 60px 20px;
                text-align: center;
                margin: 0 auto;
                flex-grow: 1;
            }

            h1 {
                font-size: 48px;
                font-weight: 700;
                color: #0E3E65;
                margin-bottom: 50px;
                letter-spacing: 1px;
                text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
            }

            .grid {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
                gap: 30px;
                justify-content: center;
                margin-bottom: 60px;
            }

            .tile {
                background: linear-gradient(145deg, #ffffff, #e6f0fa);
                border-radius: 15px;
                padding: 25px;
                transition: all 0.4s cubic-bezier(0.25, 0.8, 0.25, 1);
                box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
                display: flex;
                flex-direction: column;
                align-items: center;
                height: 140px;
                color: inherit;
                position: relative;
                overflow: hidden;
                border-left: 4px solid var(--primary-color);
                cursor: pointer;
                text-decoration: none;
            }

            .tile:hover {
                transform: translateY(-8px);
                box-shadow: 0 15px 30px rgba(0, 0, 0, 0.15);
                border-left: 4px solid #0056b3;
            }

            .tile i {
                font-size: 30px;
                margin-bottom: 15px;
                color: var(--primary-color);
                transition: transform 0.3s ease;
            }

            .tile:hover i {
                transform: scale(1.15);
            }

            .tile h4,
            .tile h2 {
                margin: 5px 0;
                font-size: 18px;
                font-weight: 600;
                color: var(--primary-color);
            }

            .tile p {
                font-size: 16px;
                font-weight: 500;
                color: var(--text-dark);
                margin: 0;
            }

            .charts-section {
                display: grid;
                grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
                gap: 40px;
                justify-content: center;
                margin-top: 60px;
                margin-bottom: 60px;
            }

            .chart-container {
                background: linear-gradient(145deg, #ffffff, #e6f0fa);
                border-radius: 15px;
                padding: 25px;
                box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
                width: 100%;
                max-width: 400px;
                border: 1px solid #e0e0e0;
                margin: 0 auto;
            }

            .bar-chart-container {
                background: linear-gradient(145deg, #ffffff, #e6f0fa);
                border-radius: 15px;
                padding: 25px;
                box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
                width: 100%;
                border: 1px solid #e0e0e0;
                margin: 0 auto;
            }

            .chart-container h3,
            .bar-chart-container h3 {
                font-size: 22px;
                color: #0E3E65;
                margin-bottom: 20px;
                text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
            }

            #applicationBarChart {
                width: 100% !important;
                max-height: 300px;
                height: auto !important;
            }

            canvas {
                max-width: 100%;
            }

            .footer {
                background: linear-gradient(to right, #e9ecef, #f8f9fa);
                padding: 20px;
                width: 100%;
                display: flex;
                justify-content: center;
                align-items: center;
                gap: 15px;
                direction: rtl;
                margin-top: auto;
                box-shadow: 0 -4px 10px rgba(0, 0, 0, 0.1);
            }

            @media (max-width: 768px) {
                .grid {
                    grid-template-columns: repeat(auto-fit, minmax(200px, 1 dumplingsfr));
                }

                .charts-section {
                    grid-template-columns: 1fr;
                }

                .chart-container,
                .bar-chart-container {
                    max-width: 100%;
                }
            }
        </style>

        <body>
            <div class="app-layout-container d-flex flex-column min-vh-100">
                <div class="container">
                    <h1>Divisional Director Stats Dashboard</h1>

                    @if (Route::has('login'))
                        @auth
                            @if (auth()->user()->hasRole('divisionaldirector'))
                                <!-- Grid of Stats Tiles -->
                                <div class="grid">
                                    <a href="{{ route('district.stats', 'total') }}" class="tile">
                                        <i class="fas fa-chart-line"></i>
                                        <h4>Total Applications</h4>
                                        <p>{{ $submittedCount }}</p>
                                    </a>
                                    <a href="{{ route('district.stats', 'verified') }}" class="tile">
                                        <i class="fas fa-check-circle"></i>
                                        <h4>Verified Applications</h4>
                                        <p>{{ $verifiedCount }}</p>
                                    </a>
                                    <a href="{{ route('district.stats', 'dd_approval') }}" class="tile">
                                        <i class="fas fa-thumbs-up"></i>
                                        <h2>DD Approval</h2>
                                        <p>{{ $ddApprovalCount }}</p>
                                    </a>
                                    <a href="{{ route('district.stats', 'nac_approved') }}" class="tile">
                                        <i class="fa fa-users" aria-hidden="true"></i>
                                        <h2>NAC Approved</h2>
                                        <p>{{ $nacApprovedCount }}</p>
                                    </a>
                                    <a href="{{ route('district.stats', 'sc_approved') }}" class="tile">
                                        <i class="fas fa-users-cog"></i>
                                        <h2>SC Approved</h2>
                                        <p>{{ $scrtyApprovedCount }}</p>
                                    </a>
                                    <a href="{{ route('district.stats', 'dwru_approved') }}" class="tile">
                                        <i class="fas fa-dove"></i>
                                        <h2>DWRU Approved</h2>
                                        <p>{{ $dwruApprovedCount }}</p>
                                    </a>
                                    <a href="{{ route('district.stats', 'director_forwarded') }}" class="tile">
                                        <i class="fas fa-user-check"></i>
                                        <h4>Director (CRPD)</h4>
                                        <p>{{ $directorForwardedCount }}</p>
                                    </a>
                                    <a href="{{ route('district.stats', 'device_handover') }}" class="tile">
                                        <i class="fas fa-handshake"></i>
                                        <h4>Device Handover</h4>
                                        <p>{{ $deviceHandoverCount }}</p>
                                    </a>
                                </div>

                                <!-- Charts Section -->
                                <div class="charts-section">
                                    <!-- NAC Pie Chart -->
                                    <div class="chart-container">
                                        <h3>NAC Status Distribution</h3>
                                        <canvas id="nacPieChart"></canvas>
                                    </div>
                                    <!-- SC Pie Chart -->
                                    <div class="chart-container">
                                        <h3>SC Status Distribution</h3>
                                        <canvas id="scrtyPieChart"></canvas>
                                    </div>
                                    <!-- DWRU Pie Chart -->
                                    <div class="chart-container">
                                        <h3>DWRU Status Distribution</h3>
                                        <canvas id="dwruPieChart"></canvas>
                                    </div>
                                </div>
                                <!-- Bar Chart -->
                                <div class="bar-chart-container">
                                    <h3>Application Stats Comparison</h3>
                                    <canvas id="applicationBarChart"></canvas>
                                </div>
                            @else
                                <h3 class="text-center">
                                    You have no access for this dashboard
                                </h3>
                            @endif
                        @endauth
                    @endif
                </div>

                <!-- Footer -->
                <div class="footer box d-flex justify-content-center align-items-center">
                    <img style="width: 50px;" src="{!! asset('images/images/PITBLOGO.png') !!}" />
                    <small style="margin-top: 15px; display: block;"><b>A Project of Government of Punjab</b></small>
                    <img style="width: 60px;" src="{!! asset('images/images/swd.png') !!}" />
                </div>
            </div>

            <script>
                // NAC Pie Chart
                const nacCtx = document.getElementById('nacPieChart').getContext('2d');
                const nacPieChart = new Chart(nacCtx, {
                    type: 'pie',
                    data: {
                        labels: ['Accept', 'Reject', 'Absent', 'Referred'],
                        datasets: [{
                            label: 'NAC Status',
                            data: [
                                {{ $nacStatuses['Accept'] ?? 0 }},
                                {{ $nacStatuses['Reject'] ?? 0 }},
                                {{ $nacStatuses['Absent'] ?? 0 }},
                                {{ $nacStatuses['Referred'] ?? 0 }}
                            ],
                            backgroundColor: [
                                '#007bff',
                                '#dc3545',
                                '#6c757d',
                                '#28a745'
                            ],
                            hoverOffset: 10
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    font: {
                                        size: 14
                                    }
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(tooltipItem) {
                                        return `${tooltipItem.label}: ${tooltipItem.raw}`;
                                    }
                                }
                            }
                        }
                    }
                });

                // SC Pie Chart
                const scrtyCtx = document.getElementById('scrtyPieChart').getContext('2d');
                const scrtyPieChart = new Chart(scrtyCtx, {
                    type: 'pie',
                    data: {
                        labels: ['Accept', 'Reject', 'Absent'],
                        datasets: [{
                            label: 'SC Status',
                            data: [
                                {{ $scrtyStatuses['Accept'] ?? 0 }},
                                {{ $scrtyStatuses['Reject'] ?? 0 }},
                                {{ $scrtyStatuses['Absent'] ?? 0 }}
                            ],
                            backgroundColor: [
                                '#007bff',
                                '#dc3545',
                                '#6c757d'
                            ],
                            hoverOffset: 10
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    font: {
                                        size: 14
                                    }
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(tooltipItem) {
                                        return `${tooltipItem.label}: ${tooltipItem.raw}`;
                                    }
                                }
                            }
                        }
                    }
                });

                // DWRU Pie Chart
                const dwruCtx = document.getElementById('dwruPieChart').getContext('2d');
                const dwruPieChart = new Chart(dwruCtx, {
                    type: 'pie',
                    data: {
                        labels: ['Accept', 'Reject', 'Absent'],
                        datasets: [{
                            label: 'DWRU Status',
                            data: [
                                {{ $dwruStatuses['Accept'] ?? 0 }},
                                {{ $dwruStatuses['Reject'] ?? 0 }},
                                {{ $dwruStatuses['Absent'] ?? 0 }}
                            ],
                            backgroundColor: [
                                '#007bff',
                                '#dc3545',
                                '#6c757d'
                            ],
                            hoverOffset: 10
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    font: {
                                        size: 14
                                    }
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(tooltipItem) {
                                        return `${tooltipItem.label}: ${tooltipItem.raw}`;
                                    }
                                }
                            }
                        }
                    }
                });

                // Bar Chart for Application Stats Comparison
                const barCtx = document.getElementById('applicationBarChart').getContext('2d');
                const barChart = new Chart(barCtx, {
                    type: 'bar',
                    data: {
                        labels: [
                            'Total',
                            'Verified',
                            'DD Approval',
                            'NAC',
                            'SC',
                            'DWRU',
                            'Director',
                            'Handover'
                        ],
                        datasets: [{
                            label: 'Number of Applications',
                            data: [
                                {{ $submittedCount }},
                                {{ $verifiedCount }},
                                {{ $ddApprovalCount }},
                                {{ $nacApprovedCount }},
                                {{ $scrtyApprovedCount }},
                                {{ $dwruApprovedCount }},
                                {{ $directorForwardedCount }},
                                {{ $deviceHandoverCount }}
                            ],
                            backgroundColor: [
                                '#007bff',
                                '#28a745',
                                '#fd7e14',
                                '#dc3545',
                                '#ffc107',
                                '#17a2b8',
                                '#6610f2',
                                '#6c757d'
                            ],
                            borderColor: [
                                '#0056b3',
                                '#1e7e34',
                                '#e06b12',
                                '#c82333',
                                '#e0a800',
                                '#138496',
                                '#520dc2',
                                '#5a6268'
                            ],
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: true,
                        aspectRatio: 2.5,
                        scales: {
                            y: {
                                beginAtZero: true,
                                title: {
                                    display: true,
                                    text: 'Number of Applications',
                                    font: {
                                        size: 14
                                    }
                                }
                            },
                            x: {
                                title: {
                                    display: true,
                                    text: 'Application Stages',
                                    font: {
                                        size: 14
                                    }
                                }
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(tooltipItem) {
                                        return `${tooltipItem.label}: ${tooltipItem.raw}`;
                                    }
                                }
                            }
                        }
                    }
                });
            </script>
        </body>
    @endsection
</x-app-layout>
