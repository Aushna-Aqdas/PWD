<x-app-layout>

    <x-slot name="header">

        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}

        </h2>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class=" overflow-hidden shadow-xl sm:rounded-lg" style="background-color:#00FF7F">
                    <x-jet-welcome />

                </div>

            </div>
        </div>
        @section('content')
            <!DOCTYPE html>
            <html lang="en">

            <head>
                <meta charset="UTF-8" />
                <meta http-equiv="X-UA-Compatible" content="IE=edge" />
                <meta name="viewport" content="width=device-width, initial-scale=1.0" />
                <meta http-equiv="Content-Security-Policy" content="media-src 'self';">
                <title>Complain Status</title>
                <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
                    integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T"
                    crossorigin="anonymous" />
                <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"
                    integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo" crossorigin="anonymous">
                </script>
                <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"
                    integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1" crossorigin="anonymous">
                </script>
                <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"
                    integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM" crossorigin="anonymous">
                </script>

                <!-- Google tag (gtag.js) -->
                <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
                <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                <script>
                    window.dataLayer = window.dataLayer || [];

                    function gtag() {
                        dataLayer.push(arguments);
                    }
                    gtag('js', new Date());
                    gtag('config', 'G-MEJMNHHFKH');
                </script>

                <style>
                    body {
                        font-family: Arial, sans-serif;
                        background-color: #f4f4f4;
                        margin: 0;
                        padding: 0;
                    }

                    .container {
                        width: 90%;
                        margin: auto;
                        padding: 20px;
                        background: #fff;
                        border-radius: 12px;
                        box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
                        margin-top: 30px;
                        margin-bottom: 30px;
                        overflow-x: hidden;
                    }

                    h3 {
                        text-align: center;
                        margin-bottom: 1rem;
                        padding: 0.5rem 1rem;
                        margin-left: auto;
                        background: linear-gradient(to bottom, #3363d4, #2857a7);
                        color: white;
                        font-size: 2.5rem;
                        font-weight: bold;
                        border-radius: 10px;
                        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
                        text-transform: uppercase;
                        letter-spacing: 1px;
                    }

                    .card {
                        border-radius: 12px;
                        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                        margin-bottom: 20px;
                    }

                    .card-header {
                        background: linear-gradient(to left, #1A6FB5, #176AAF);
                        color: #fff;
                        font-size: 18px;
                        font-weight: bold;
                        border-bottom: 0;
                        border-radius: 12px 12px 0 0;
                    }

                    .card-body {
                        padding: 20px;
                    }

                    .charts {
                        display: flex;
                        justify-content: center;
                        align-items: center;
                        height: 600px;
                        margin-top: 20px;
                        position: relative;
                    }

                    .chart-container {
                        width: 100%;
                        height: 100%;
                        max-width: 700px;
                        max-height: 700px;
                    }

                    canvas {
                        max-width: 100%;
                        height: 100% !important;
                        border-radius: 12px;
                        background-color: #f9f9f9;
                        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                        padding: 15px;
                    }


                    table {
                        width: 100%;
                        border-collapse: collapse;
                        margin-bottom: 20px;
                    }

                    th,
                    td {
                        border: 1px solid #ddd;
                        padding: 8px;
                        text-align: left;
                    }

                    th {
                        background-color: #f2f2f2;
                        font-weight: bold;
                    }

                    .user-info {
                        margin-bottom: 20px;
                    }

                    .user-info p {
                        font-size: 16px;
                        margin: 5px 0;
                    }
                </style>
            </head>

            <body>
                <div class="container">
                    <h3 class="text-center mb-4">Complaint Status</h3>
                    <div class="card">
                        <div class="card-header">
                            User Information
                        </div>
                        <div class="card-body user-info">
                            <p><strong>CNIC:</strong> {{ $cnic ?? 'N/A' }}</p>
                            <p><strong>Total Complaints:</strong> {{ $totalCount }}</p>
                        </div>
                    </div>

                    <div class="card">
                        <div class="card-header">
                            Complaint Details
                        </div>
                        <div class="card-body">
                            @if (count($complaintDetails) > 0)
                                <table>
                                    <thead>
                                        <tr>
                                            <th>Complaint Details</th>
                                            <th>Category</th>
                                            <th>Sub-Category</th>
                                            <th>Status</th>
                                            <th>Registration Date</th>
                                            <th>Resolved Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($complaintDetails as $detail)
                                            <tr>
                                                <td>{{ $detail['complaint_details'] }}</td>
                                                <td>{{ $detail['category'] }}</td>
                                                <td>{{ $detail['subcategory'] }}</td>
                                                <td>{{ $detail['status'] === 'resolved' ? 'Resolved' : 'Pending' }}</td>
                                                <td>{{ $detail['reg_date'] }}</td>
                                                <td>{{ $detail['resolved_date'] ?? 'Date Pending' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            @else
                                <p>No complaint details found.</p>
                            @endif
                        </div>
                    </div>

                    <div class="charts">
                        <div class="chart-container">
                            <canvas id="statusChart"></canvas>
                        </div>
                    </div>
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', function() {
                        const ctx = document.getElementById('statusChart').getContext('2d');

                        const gradientResolved = ctx.createLinearGradient(0, 0, 0, 400);
                        gradientResolved.addColorStop(0, 'rgba(173, 216, 230, 0.5)'); 
                        gradientResolved.addColorStop(1, 'rgba(100, 149, 237, 0.8)'); 

                        const gradientPending = ctx.createLinearGradient(0, 0, 0, 400);
                        gradientPending.addColorStop(0, 'rgba(211, 211, 211, 0.5)'); 
                        gradientPending.addColorStop(1, 'rgba(169, 169, 169, 0.8)'); 

                        new Chart(ctx, {
                            type: 'pie',
                            data: {
                                labels: ['Pending', 'Resolved'],
                                datasets: [{
                                    label: 'Number of Complaints',
                                    data: [{{ $pendingCount }}, {{ $resolvedCount }}],
                                    backgroundColor: [gradientPending, gradientResolved],
                                    borderColor: ['rgba(255, 255, 255, 1)', 'rgba(255, 255, 255, 1)'],
                                    borderWidth: 2
                                }]
                            },
                            options: {
                                responsive: true,
                                plugins: {
                                    legend: {
                                        position: 'top',
                                    },
                                    tooltip: {
                                        callbacks: {
                                            label: function(context) {
                                                let label = context.label || '';
                                                if (context.parsed > 0) {
                                                    label += ': ' + context.parsed + ' complaints';
                                                }
                                                return label;
                                            }
                                        }
                                    }
                                }
                            }
                        });
                    });
                </script>
            </body>

            </html>
        @endsection
</x-app-layout>
