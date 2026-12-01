{{-- <x-app-layout>
    <x-slot name="header"></x-slot>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @section('content')
        <head>
            <meta charset="UTF-8">
            <meta http-equiv="X-UA-Compatible" content="IE=edge">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Division Director - {{ $title }} by District</title>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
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
                    max-width: 800px;
                }

                th, td {
                    padding: 15px;
                    text-align: left;
                    border-bottom: 1px solid #e0e0e0;
                }

                th {
                    background: var(--primary-color);
                    color: var(--text-white);
                    font-weight: 600;
                    font-size: 16px;
                }

                td {
                    font-size: 14px;
                    color: var(--text-dark);
                }

                tr:hover {
                    background: #f1f5f9;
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
                        padding: 20px;
                    }

                    h1 {
                        font-size: 28px;
                    }

                    th, td {
                        padding: 10px;
                        font-size: 12px;
                    }
                }
            </style>
        </head>

        <body>
            <div class="app-layout-container d-flex flex-column min-vh-100">
                <div class="container">
                    <h1>{{ $title }} by District</h1>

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
                                            @foreach ($districts as $district)
                                                <tr>
                                                    <td>
                                                        <a href="{{ route('division.stats.applicants', ['metric' => $metric, 'districtId' => $district->district_id]) }}">
                                                            {{ $district->district_name }}
                                                        </a>
                                                    </td>
                                                    <td>{{ $district->count }}</td>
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

                <div class="footer box d-flex justify-content-center align-items-center">
                    <img style="width: 50px;" src="{!! asset('images/images/PITBLOGO.png') !!}" />
                    <small style="margin-top: 15px; display: block;"><b>A Project of Government of Punjab</b></small>
                    <img style="width: 60px;" src="{!! asset('images/images/swd.png') !!}" />
                </div>
            </div>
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
            <title>Division Director - {{ $title }} by District</title>
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
            <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
            <script src="https://cdn3.devexpress.com/jslib/23.1.4/js/exceljs.min.js"></script>
            <script src="https://cdn3.devexpress.com/jslib/23.1.4/js/FileSaver.min.js"></script>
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
                    display: flex;
                    flex-direction: column;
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
                    max-width: 800px;
                }

                th, td {
                    padding: 15px;
                    text-align: left;
                    border-bottom: 1px solid #e0e0e0;
                }

                th {
                    background: var(--primary-color);
                    color: var(--text-white);
                    font-weight: 600;
                    font-size: 16px;
                }

                td {
                    font-size: 14px;
                    color: var(--text-dark);
                }

                tr:hover {
                    background: #f1f5f9;
                }

                a {
                    color: var(--primary-color);
                    text-decoration: none;
                    font-weight: 500;
                }

                a:hover {
                    text-decoration: underline;
                }

                .export-button {
                    background-color: var(--primary-color);
                    color: var(--text-white);
                    padding: 10px 20px;
                    border: none;
                    border-radius: 5px;
                    cursor: pointer;
                    font-size: 16px;
                    margin-bottom: 20px;
                    transition: background-color 0.3s;
                }

                .export-button:hover {
                    background-color: #0056b3;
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
                        padding: 20px;
                    }

                    h1 {
                        font-size: 28px;
                    }

                    th, td {
                        padding: 10px;
                        font-size: 12px;
                    }
                }
            </style>
        </head>

        <body>
            <div class="app-layout-container d-flex flex-column min-vh-100">
                <div class="container">
                    <h1>{{ $title }} by District</h1>

                    @if (Route::has('login'))
                        @auth
                            @if (auth()->user()->hasRole('divisionaldirector'))
                                <div class="table-container">
                                    <button class="export-button" onclick="exportToExcel()">Export to Excel</button>
                                    <table>
                                        <thead>
                                            <tr>
                                                <th>District</th>
                                                <th>Count</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($districts as $district)
                                                <tr>
                                                    <td>
                                                        <a href="{{ route('division.stats.applicants', ['metric' => $metric, 'districtId' => $district->district_id]) }}">
                                                            {{ $district->district_name }}
                                                        </a>
                                                    </td>
                                                    <td>{{ $district->count }}</td>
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

                <div class="footer box d-flex justify-content-center align-items-center">
                    <img style="width: 50px;" src="{!! asset('images/images/PITBLOGO.png') !!}" />
                    <small style="margin-top: 15px; display: block;"><b>A Project of Government of Punjab</b></small>
                    <img style="width: 60px;" src="{!! asset('images/images/swd.png') !!}" />
                </div>
            </div>

            <script>
                function exportToExcel() {
                    const workbook = new ExcelJS.Workbook();
                    const worksheet = workbook.addWorksheet('District Breakdown');

                    // Add headers
                    worksheet.addRow(['District', 'Count']);

                    // Add data
                    @foreach ($districts as $district)
                        worksheet.addRow([
                            "{{ $district->district_name }}",
                            {{ $district->count }}
                        ]);
                    @endforeach

                    // Style headers
                    worksheet.getRow(1).font = { bold: true };
                    worksheet.getRow(1).fill = {
                        type: 'pattern',
                        pattern: 'solid',
                        fgColor: { argb: '007BFF' }
                    };
                    worksheet.getRow(1).font = { color: { argb: 'FFFFFF' } };

                    // Auto width for columns
                    worksheet.columns.forEach(column => {
                        let maxLength = 0;
                        column.eachCell({ includeEmpty: true }, cell => {
                            const columnLength = cell.value ? cell.value.toString().length : 10;
                            if (columnLength > maxLength) {
                                maxLength = columnLength;
                            }
                        });
                        column.width = maxLength < 10 ? 10 : maxLength + 2;
                    });

                    // Export to Excel
                    workbook.xlsx.writeBuffer().then(buffer => {
                        const blob = new Blob([buffer], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
                        saveAs(blob, "{{ $title }}_by_District.xlsx");
                    });
                }
            </script>
        </body>
    @endsection
</x-app-layout>
