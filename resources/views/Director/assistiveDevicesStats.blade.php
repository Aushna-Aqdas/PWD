<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('') }}
        </h2>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <x-jet-welcome />
                    @section('content')
                        <!DOCTYPE html>
                        <html lang="en">

                        <head>
                            <meta charset="UTF-8">
                            <meta name="viewport" content="width=device-width, initial-scale=1.0">
                            <link type="text/css"
                                href="{{ asset('http://fonts.googleapis.com/css?family=Open+Sans:400italic,600italic,400,600') }}"
                                rel='stylesheet'>
                            <link rel="stylesheet"
                                href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css"
                                integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh"
                                crossorigin="anonymous">
                            <link rel="stylesheet"
                                href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
                            <link rel="icon" type="image/x-icon" href="/images/BM/64.png" />
                            <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

                            <!-- Google tag (gtag.js) -->
                            <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>

                            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
                            <script src="https://cdnjs.cloudflare.com/ajax/libs/exceljs/4.3.0/exceljs.min.js"></script>
                            <script src="https://cdnjs.cloudflare.com/ajax/libs/FileSaver.js/2.0.5/FileSaver.min.js"></script>
                            <script>
                                window.dataLayer = window.dataLayer || [];

                                function gtag() {
                                    dataLayer.push(arguments);
                                }
                                gtag('js', new Date());
                                gtag('config', 'G-MEJMNHHFKH');
                            </script>
                            <style>
                                .container {
                                    padding: 20px;
                                    border-radius: 8px;
                                    background-color: #fff;
                                    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
                                }

                                .heading {
                                    text-align: center;
                                    background-color: #A7A405;
                                    padding: 20px;
                                    border-radius: 8px;
                                    margin-bottom: 20px;
                                    color: white;

                                }

                                .total-count {
                                    background-color: #fff;
                                    color: #000;
                                    border-radius: 5px;
                                    padding: 1px 7px;
                                    box-shadow: 0 0 5px rgba(0, 0, 0, 0.1);
                                }

                                .list-group-item {
                                    font-size: 16px;
                                    padding: 10px;
                                    text-align: start;
                                }

                                .badge {
                                    font-size: 14px;
                                }

                                .color-plate {
                                    margin-right: 3%;
                                    border-radius: 10px;
                                    height: 25px;
                                    width: 25px;
                                    border-radius: 50%;

                                }
                                .exportexcel{
                                    /* text-align: end; */

                                }
                            </style>
                        </head>

                        <body>

                            <div class="py-12">
                                <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                                        <div class="container">
                                            <h2 class="heading">
                                                Assistive Devices Stats for {{ $districtName }} -
                                                {{ $status }}: <span class="total-count">{{ $totalDevices }}</span>
                                            </h2>
                                            <div style="display: flex; justify-content: flex-end;">
                                                <button id="export-excel" class="btn btn-success">Export Excel</button>
                                            </div>
                                            

                                            <div class="row">
                                                <div class="col-md-6">
                                                    <h4 class="text-center mt-4">Assistive Devices</h4>
                                                    <ul class="list-group">
                                                        @php
                                                            $colors = [
                                                                '#FF6384',
                                                                '#36A2EB',
                                                                '#FFCE56',
                                                                '#4BC0C0',
                                                                '#870103',
                                                                '#C2FF3E',
                                                                '#978863',
                                                                '#414B7C',
                                                                '#E90D0D',
                                                                '#0D7828F3',
                                                                '#3C4E86B3',
                                                                '#767676B3',
                                                                '#3C453C',
                                                                '#169400',
                                                                '#AA00FFF3',
                                                                '#90975BB3',
                                                                '#767676B3',
                                                            ];
                                                        @endphp
                                                        @foreach ($assistiveDevicesStats as $index => $device)
                                                            <li class="list-group-item d-flex align-items-center">
                                                                <span class="color-plate text-center"
                                                                    style="background-color: {{ $colors[$index % count($colors)] }}; color: white;">
                                                                    <p style="">
                                                                        {{ $index }}
                                                                    </p>
                                                                </span>
                                                                {{ $device->name }}
                                                                <span class="badge badge-primary badge-pill"
                                                                    style="margin-left: auto;">{{ $device->assistive_device_count }}
                                                                </span>
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>

                                                <div class="col-md-6">
                                                    <canvas style="margin-top: 50px;" id="assistiveDevicesChart"></canvas>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    const ctx = document.getElementById('assistiveDevicesChart').getContext('2d');
                                    const data = {
                                        labels: {!! json_encode(collect($assistiveDevicesStats)->pluck('name')) !!},
                                        datasets: [{
                                            label: 'Assistive Devices',
                                            data: {!! json_encode(collect($assistiveDevicesStats)->pluck('assistive_device_count')) !!},
                                            backgroundColor: [
                                                '#FF6384',
                                                '#36A2EB',
                                                '#FFCE56',
                                                '#4BC0C0',
                                                '#870103',
                                                '#C2FF3E',
                                                '#978863',
                                                '#414B7C',
                                                '#E90D0D',
                                                '#0D7828F3',
                                                '#3C4E86B3',
                                                '#767676B3',
                                                '#3C453C',
                                                '#169400',
                                                '#AA00FFF3',
                                                '#90975BB3',
                                                '#767676B3',
                                            ],
                                            hoverOffset: 6
                                        }]
                                    };
                                    const config = {
                                        type: 'pie',
                                        data: data,
                                        options: {
                                            responsive: true,
                                            plugins: {
                                                legend: {
                                                    position: 'top',
                                                },
                                                title: {
                                                    display: true,
                                                    text: 'Assistive Devices Distribution'
                                                }
                                            }
                                        },
                                    };
                                    new Chart(ctx, config);
                                });
                            </script>

                            <script>
                                document.getElementById('export-excel').addEventListener('click', function() {
                                    const workbook = new ExcelJS.Workbook();
                                    const worksheet = workbook.addWorksheet('Assistive Devices Stats');

                                    worksheet.addRow(['District', 'Status', 'Assistive Device', 'Count']);

                                    const districtName = '{{ $districtName }}';
                                    const status = '{{ $status }}';
                                    const assistiveDevicesStats = {!! json_encode($assistiveDevicesStats) !!};

                                    assistiveDevicesStats.forEach(device => {
                                        worksheet.addRow([districtName, status, device.name, device.assistive_device_count]);
                                    });

                                    worksheet.columns.forEach(column => {
                                        let maxLength = 0;
                                        column.eachCell({
                                            includeEmpty: true
                                        }, cell => {
                                            const columnLength = cell.value ? cell.value.toString().length : 10;
                                            if (columnLength > maxLength) {
                                                maxLength = columnLength;
                                            }
                                        });
                                        column.width = maxLength < 10 ? 10 : maxLength + 2;
                                    });

                                    workbook.xlsx.writeBuffer().then(buffer => {
                                        saveAs(new Blob([buffer]), `Assistive_Devices_Stats_${districtName}_${status}.xlsx`);
                                    });
                                });
                            </script>
                        </body>
                        </html>
                    @endsection
                </div>
            </div>
        </div>
</x-app-layout>
