<x-app-layout>
    <x-slot name="header"></x-slot>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @section('content')
        <head>
            <meta charset="UTF-8">
            <meta http-equiv="X-UA-Compatible" content="IE=edge">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Divisional Director - {{ $metricTitle }} by District</title>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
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
                padding: 25px;
                box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2);
                margin-bottom: 60px;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                margin: 0 auto;
            }

            th, td {
                padding: 15px;
                text-align: left;
                border-bottom: 1px solid #ddd;
            }

            th {
                background-color: var(--primary-color);
                color: var(--text-white);
                font-weight: 600;
            }

            tr:hover {
                background-color: #f1f1f1;
            }

            a {
                color: var(--primary-color);
                text-decoration: none;
                font-weight: 500;
            }

            a:hover {
                text-decoration: underline;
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

                table {
                    font-size: 14px;
                }

                th, td {
                    padding: 10px;
                }
            }
        </style>

        <body>
            <div class="app-layout-container d-flex flex-column min-vh-100">
                <div class="container">
                    <h1>{{ $metricTitle }} by District</h1>

                    @if (Route::has('login'))
                        @auth
                            @if (auth()->user()->hasRole('divisionaldirector'))
                                <div class="table-container">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th>District</th>
                                                <th>Count</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($districtCounts as $district)
                                                <tr>
                                                    <td>
                                                        <a href="{{ route('applicant.list', [$metric, $district['id']]) }}">
                                                            {{ $district['name'] }}
                                                        </a>
                                                    </td>
                                                    <td>{{ $district['count'] }}</td>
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
        </body>
    @endsection
</x-app-layout>
