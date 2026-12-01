<x-app-layout>
    <x-slot name="header"></x-slot>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @section('content')
        <head>
            <meta charset="UTF-8">
            <meta http-equiv="X-UA-Compatible" content="IE=edge">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Divisional Director - {{ $metricTitle }} in {{ $districtName }}</title>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
            <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
            <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">
            <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
            <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
            <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
            <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
        </head>

        <style>
            :root {
                --primary-color: #007bff;
                --secondary-color: #6c757d;
                --tile-bg: #ffffff;
                --shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
                --text-white: #ffffff;
                --text-dark: #2c3e50;
                --table-border: #e0e0e0;
                --table-hover: #f8f9fa;
                --table-stripe: #f5f7fa;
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
                font-size: 36px;
                font-weight: 700;
                color: #0E3E65;
                margin-bottom: 40px;
                letter-spacing: 1px;
                text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.1);
            }

            .table-container {
                background: linear-gradient(145deg, #ffffff, #e6f0fa);
                border-radius: 15px;
                padding: 30px;
                box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
                margin-bottom: 60px;
                border: 1px solid var(--table-border);
            }

            #applicantsTable {
                width: 100%;
                margin: 0 auto;
                border-collapse: separate;
                border-spacing: 0;
                border-radius: 8px;
                overflow: hidden;
            }

            #applicantsTable thead th {
                background-color: var(--primary-color);
                color: var(--text-white);
                font-weight: 600;
                padding: 16px 20px;
                text-align: left;
                font-size: 15px;
                border-bottom: 2px solid var(--table-border);
            }

            #applicantsTable tbody td {
                padding: 14px 20px;
                font-size: 14px;
                color: var(--text-dark);
                border-bottom: 1px solid var(--table-border);
            }

            #applicantsTable tbody tr:nth-child(even) {
                background-color: var(--table-stripe);
            }

            #applicantsTable tbody tr:hover {
                background-color: var(--table-hover);
                transition: background-color 0.2s ease;
            }

            .dataTables_wrapper .dataTables_length,
            .dataTables_wrapper .dataTables_filter {
                margin-bottom: 25px;
                color: var(--text-dark);
            }

            .dataTables_wrapper .dataTables_filter input {
                border: 1px solid var(--table-border);
                border-radius: 4px;
                padding: 8px;
                margin-left: 10px;
            }

            .dataTables_wrapper .dataTables_length select {
                border: 1px solid var(--table-border);
                border-radius: 4px;
                padding: 8px;
            }

            .dataTables_wrapper .dt-buttons {
                margin-bottom: 25px;
                text-align: left;
            }

            .dt-button {
                background-color: var(--primary-color);
                color: var(--text-white);
                border: none;
                border-radius: 4px;
                padding: 10px 20px;
                font-size: 14px;
                cursor: pointer;
                transition: background-color 0.3s ease;
            }

            .dt-button:hover {
                background-color: #0056b3;
            }

            .dataTables_wrapper .dataTables_paginate .paginate_button {
                padding: 8px 12px;
                margin: 0 2px;
                border: 1px solid var(--table-border);
                border-radius: 4px;
                color: var(--primary-color);
                background-color: var(--tile-bg);
            }

            .dataTables_wrapper .dataTables_paginate .paginate_button.current,
            .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
                background-color: var(--primary-color);
                color: var(--text-white);
                border-color: var(--primary-color);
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
                .container {
                    padding: 30px 10px;
                }

                #applicantsTable {
                    font-size: 13px;
                }

                #applicantsTable th,
                #applicantsTable td {
                    padding: 10px 12px;
                }

                .dataTables_wrapper .dataTables_length,
                .dataTables_wrapper .dataTables_filter {
                    margin-bottom: 15px;
                }

                .dataTables_wrapper .dt-buttons {
                    margin-bottom: 15px;
                }
            }
        </style>

        <body>
            <div class="app-layout-container d-flex flex-column min-vh-100">
                <div class="container">
                    <h1>{{ $metricTitle }} in {{ $districtName }}</h1>

                    @if (Route::has('login'))
                        @auth
                            @if (auth()->user()->hasRole('divisionaldirector'))
                                <div class="table-container">
                                    <table id="applicantsTable" class="display">
                                        <thead>
                                            <tr>
                                                <th>Name</th>
                                                <th>CNIC</th>
                                                <th>Phone</th>
                                                <th>District</th>
                                                <th>Tehsil</th>
                                                <th>Device</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($applicants as $applicant)
                                                <tr>
                                                    <td>{{ $applicant->name }}</td>
                                                    <td>{{ $applicant->cnic }}</td>
                                                    <td>{{ $applicant->phone }}</td>
                                                    <td>{{ $applicant->district_name }}</td>
                                                    <td>{{ $applicant->tehsil_name }}</td>
                                                    <td>{{ $applicant->device_name }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <h3 class="text-center">
                                    You have no access for this page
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
                $(document).ready(function() {
                    $('#applicantsTable').DataTable({
                        dom: 'Bfrtip',
                        buttons: [
                            {
                                extend: 'excelHtml5',
                                title: '{{ $metricTitle }} - {{ $districtName }}',
                                text: 'Export to Excel'
                            }
                        ],
                        pageLength: 10,
                        responsive: true,
                        columnDefs: [
                            { width: '20%', targets: 0 }, // Name
                            { width: '20%', targets: 1 }, // CNIC
                            { width: '15%', targets: 2 }, // Phone
                            { width: '15%', targets: 3 }, // District
                            { width: '15%', targets: 4 }, // Tehsil
                            { width: '15%', targets: 5 }  // Device
                        ]
                    });
                });
            </script>
        </body>
    @endsection
</x-app-layout>
