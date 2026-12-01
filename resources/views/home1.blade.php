@extends('layouts.app1')
  <!-- Google tag (gtag.js) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'G-MEJMNHHFKH');
  </script>
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <canvas id="roleBarChart" width="400" height="200"></canvas>
    </div>
</div>

<script>
    // Sample data for the pie chart
    var ctx = document.getElementById('myPieChart').getContext('2d');
    var myPieChart = new Chart(ctx, {
        type: 'pie',
        data: {
            labels: ['id', 'name', 'cnic',,],
            datasets: [{
                label: 'My Pie Chart',
                data: [19, 12, 3, 5, 2, 3],
                backgroundColor: [
                    'rgba(255, 71, 107, 0.5)',
                    'rgba(54, 162, 235, 0.2)',
                    'rgba(255, 206, 86, 0.2)',
                    'rgba(204, 168, 69, 0.5)',
                    'rgba(153, 102, 255, 0.2)',
                    'rgba(255, 159, 64, 0.2)'
                ],
                borderColor: [
                    'rgba(255, 99, 132, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(75, 192, 192, 1)',
                    'rgba(153, 102, 255, 1)',
                    'rgba(255, 159, 64, 1)'
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                },
                tooltip: {
                    callbacks: {
                        label: function(tooltipItem) {
                            var dataLabel = tooltipItem.label || '';
                            var value = tooltipItem.raw;
                            var total = tooltipItem.chart._metasets[tooltipItem.datasetIndex].total;
                            var percentage = ((value / total) * 100).toFixed(2);
                            return dataLabel + ': ' + value + ' (' + percentage + '%)';
                        }
                    }
                },
            }
        }
    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('roleBarChart').getContext('2d');
        const roleCounts = @json($roleCounts);

        const labels = roleCounts.map(role => role.name);
        const data = roleCounts.map(role => role.count);

        // Define an array of colors for the bars
        const backgroundColors = [
            'rgba(75, 192, 192, 0.7)',
            'rgba(54, 162, 235, 0.7)',
            'rgba(255, 206, 86, 0.7)',
            'rgba(255, 99, 132, 0.7)',
            'rgba(153, 102, 255, 0.7)',
            'rgba(255, 159, 64, 0.7)',
             'rgba(201, 203, 207, 0.7)'
        ];

        const borderColors = [
            'rgba(75, 192, 192, 0.7)',
            'rgba(54, 162, 235, 0.7)',
            'rgba(255, 206, 86, 0.7)',
            'rgba(255, 99, 132, 0.7)',
            'rgba(153, 102, 255, 0.7)',
            'rgba(255, 159, 64, 0.7)',
             'rgba(201, 203, 207, 0.7)'
        ];

        const barChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Number of Users',
                    data: data,
                    backgroundColor: backgroundColors.slice(0, data.length),
                    borderColor: borderColors.slice(0, data.length),
                    borderWidth: 1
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
                            label: function (tooltipItem) {
                                return tooltipItem.label + ': ' + tooltipItem.raw + ' users';
                            }
                        }
                    }
                }
            }
        });
    });
</script>

@endsection
