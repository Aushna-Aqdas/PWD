@extends('frontside.layouts.app')

@section('style')
    <style>
        .progress-container {
            margin-top: 20px;
        }
        .progress {
            background-color: #f3f3f3;
            border-radius: 13px;
            height: 30px;
            width: 100%;
            position: relative;
        }
        .progress-bar {
            height: 100%;
            border-radius: 13px;
        }
        .bar-label {
            position: absolute;
            width: 100%;
            text-align: center;
            line-height: 30px;
            font-weight: bold;
            font-size: 13px;
        }
        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }
        th, td {
            padding: 0; /* Remove padding */
            margin: 0;  /* Remove margin */
            text-align: left;
            border: 1px solid #ddd;
            position: relative; /* To position the button at the end */
        }
        .sort-button {
            background-color: #6c757d; /* bg-secondary class equivalent */
            border: none;
            color: white;
            padding: 5px 10px;
            cursor: pointer;
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            margin-right: -10px;
            align-items: center;
        }
        .sort-icon {
            margin-left: 5px;
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
@endsection

@section('content')
<div class="container">
    <div class="mt-4">
        <div class="card">
            <div class="card-body">
                @auth
                @if(session('status'))
                    <div class="alert alert-info">
                        {{ session('status') }}
                    </div>
                @endif

                <!-- Table Section -->
                <div class="progress-container">
                    <table id="districtTable">
                        <thead>
                            <tr style="background-color: rgb(148, 207, 237);">
                                <th></th>
                                <th style="text-align: center;">Himmatcard Distribution</th>
                                <th colspan="7" style="text-align: center;">{{ \Carbon\Carbon::now()->format('F Y') }}</th>
                            </tr>
                            <tr style="font-size: 14px; background-color: rgb(177, 224, 235);">
                                <th style="width:150px; padding-left:5px;">
                                    District
                                    <button id="sortAlpha" class="sort-button">
                                        <i class="fas fa-sort sort-icon" id="alphaIcon"></i>
                                    </button>
                                </th>
                                <th>
                                    Successful
                                    <button id="sortProgress" class="sort-button">
                                        <i class="fas fa-sort sort-icon" id="progressIcon"></i>
                                    </button>
                                </th>
                                @for ($i = 6; $i >= 0; $i--)
                                    <th style="width: 74px;">
                                        {{ \Carbon\Carbon::now()->subDays($i)->format('D') }}
                                        <button id="sortDay{{ $i }}" class="sort-button">
                                            <i class="fas fa-sort sort-icon" id="day{{ $i }}Icon"></i>
                                        </button>
                                    </th>
                                @endfor
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $totalAccounts = 0;
                                $accountNumbers =0;
                                $dateTotals = array_fill(0, 7, 0);
                            @endphp
                            @foreach($districtsData as $index => $data)
                                @php
                                    $totalAccounts += $data['total_accounts'] ?? 0;
                                    $accountNumbers += $data['account_numbers'] ?? 0;
                                    for ($i = 6; $i >= 0; $i--) {
                                        $key = 'day_' . $i;
                                        $dateTotals[$i] += $data[$key] ?? 0;
                                    }

                                    // Progress bar color logic
                                    $percentage = $data['total_accounts'] > 0 
                                        ? ($data['total_accounts'] / $data['account_numbers']) * 100 
                                        : 0;

                                    $shade = $percentage >= 60 ? 'green' : ($percentage >= 30 ? 'orange' : 'red');
                                @endphp
                                <tr class="{{ $index % 2 == 0 ? '' : 'table-secondary' }}">
                                    <td style="text-align: left; padding-left: 5px;">{{ $data['district'] }}</td>
                                    <td>
                                        <div class="progress">
                                            <div class="progress-bar" style="width: {{ $percentage }}%; background-color: {{ $shade }};"></div>
                                            <div class="bar-label">
                                                {{ $data['total_accounts'] ?? 0 }}/{{ $data['account_numbers'] ?? 0 }} ({{ number_format($percentage, 2) }}%)
                                            </div>
                                        </div>
                                    </td>
                                    @for ($i = 6; $i >= 0; $i--)
                                        <td style="text-align: center;">{{ $data['day_' . $i] ?? 0 }}</td>
                                    @endfor
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot style="background-color: rgb(148, 207, 237);">
                            <tr>
                                <td>Total</td>
                                <td style="text-align: center;"><b>{{ $totalAccounts }}/{{ $accountNumbers }}</b></td>
                                @foreach($dateTotals as $total)
                                    <td style="text-align: center;"><b>{{ $total }}</b></td>
                                @endforeach
                            </tr>
                        </tfoot>
                    </table>
                </div>

                @endauth
            </div>
        </div>
    </div>
</div>
@endsection
