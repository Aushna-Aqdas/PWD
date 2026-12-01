<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Monthly Progress Report - {{ $reportData['month_name'] }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            line-height: 1.4;
            color: #333;
        }
        
        .container {
            padding: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 20px;
            padding: 15px;
            background: #0d6efd;
            color: white;
        }
        
        .header h1 {
            font-size: 18px;
            margin-bottom: 5px;
        }
        
        .header h2 {
            font-size: 14px;
            margin-bottom: 3px;
        }
        
        .header p {
            font-size: 10px;
        }
        
        .section {
            margin-bottom: 20px;
        }
        
        .section-title {
            background: #e9ecef;
            padding: 8px;
            font-size: 13px;
            font-weight: bold;
            color: #0d6efd;
            border-left: 4px solid #0d6efd;
            margin-bottom: 10px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        
        table th, table td {
            border: 1px solid #dee2e6;
            padding: 6px 8px;
            text-align: center;
        }
        
        table th {
            background: #e9ecef;
            font-weight: bold;
            font-size: 10px;
        }
        
        table td {
            font-size: 10px;
        }
        
        .text-left {
            text-align: left !important;
        }
        
        .text-right {
            text-align: right !important;
        }
        
        .info-grid {
            display: table;
            width: 100%;
            margin-bottom: 15px;
        }
        
        .info-row {
            display: table-row;
        }
        
        .info-cell {
            display: table-cell;
            padding: 5px;
            border: 1px solid #dee2e6;
            width: 33.33%;
        }
        
        .info-label {
            font-weight: bold;
            font-size: 9px;
            color: #666;
            display: block;
            margin-bottom: 2px;
        }
        
        .info-value {
            font-size: 10px;
        }
        
        .total-row {
            background: #d1e7dd;
            font-weight: bold;
        }
        
        .highlight-total {
            background: #198754;
            color: white;
            font-weight: bold;
        }
        
        .warning-box {
            border: 2px solid #ffc107;
            background: #fff3cd;
            padding: 15px;
            margin-top: 20px;
        }
        
        .warning-box h3 {
            color: #dc3545;
            font-size: 12px;
            margin-bottom: 10px;
        }
        
        .warning-box ul {
            margin-left: 20px;
            margin-bottom: 10px;
        }
        
        .warning-box li {
            margin-bottom: 3px;
            font-size: 10px;
        }
        
        .signature {
            text-align: right;
            margin-top: 15px;
            font-style: italic;
            font-size: 10px;
        }
        
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <div class="container">
        
        <!-- Header -->
        <div class="header">
            <h1>Monthly Progress Report</h1>
            <h2>Centre for Disabled (NASHEMAN) – {{ $reportData['district_name'] }}</h2>
            <p>Reported Period: {{ $reportData['month_name'] }}</p>
        </div>

        <!-- Institution Details -->
        <div class="section">
            <div class="section-title">Institution Details</div>
            <div class="info-grid">
                <div class="info-row">
                    <div class="info-cell">
                        <span class="info-label">Date of Establishment</span>
                        <span class="info-value">July 1989</span>
                    </div>
                    <div class="info-cell">
                        <span class="info-label">Name of Officer</span>
                        <span class="info-value">{{ $reportData['user']->name ?? 'N/A' }}</span>
                    </div>
                    <div class="info-cell">
                        <span class="info-label">Office Phone</span>
                        <span class="info-value">{{ $reportData['user']->office_phone ?? 'N/A' }}</span>
                    </div>
                </div>
                <div class="info-row">
                    <div class="info-cell">
                        <span class="info-label">Mobile Number</span>
                        <span class="info-value">{{ $reportData['user']->phone ?? $reportData['user']->mobile ?? 'N/A' }}</span>
                    </div>
                    <div class="info-cell">
                        <span class="info-label">Email Address</span>
                        <span class="info-value">{{ $reportData['user']->email ?? 'N/A' }}</span>
                    </div>
                    <div class="info-cell">
                        <span class="info-label">District</span>
                        <span class="info-value">{{ $reportData['district_name'] ?? 'N/A' }}</span>
                    </div>
                </div>
            </div>
            <div style="border: 1px solid #dee2e6; padding: 5px;">
                <span class="info-label">Postal Address</span>
                <span class="info-value">{{ $reportData['user']->address ?? 'N/A' }}</span>
            </div>
        </div>

        <!-- Residential Boarders -->
        <div class="section">
            <div class="section-title">Residential Boarders</div>
            <table>
                <thead>
                    <tr>
                        <th>Description</th>
                        <th>Physically Disabled</th>
                        <th>Slow Learner</th>
                        <th>Deaf</th>
                        <th>Blind</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-left">Carried over from previous month</td>
                        <td>{{ $reportData['residential']['carried_over']['physically_disabled'] }}</td>
                        <td>{{ $reportData['residential']['carried_over']['slow_learner'] }}</td>
                        <td>{{ $reportData['residential']['carried_over']['deaf'] }}</td>
                        <td>{{ $reportData['residential']['carried_over']['blind'] }}</td>
                        <td>{{ $reportData['residential']['carried_over']['total'] }}</td>
                    </tr>
                    <tr>
                        <td class="text-left">Admitted during the month</td>
                        <td>{{ $reportData['residential']['admitted']['physically_disabled'] }}</td>
                        <td>{{ $reportData['residential']['admitted']['slow_learner'] }}</td>
                        <td>{{ $reportData['residential']['admitted']['deaf'] }}</td>
                        <td>{{ $reportData['residential']['admitted']['blind'] }}</td>
                        <td>{{ $reportData['residential']['admitted']['total'] }}</td>
                    </tr>
                    <tr>
                        <td class="text-left">Discharged after training</td>
                        <td>{{ $reportData['residential']['discharged']['physically_disabled'] }}</td>
                        <td>{{ $reportData['residential']['discharged']['slow_learner'] }}</td>
                        <td>{{ $reportData['residential']['discharged']['deaf'] }}</td>
                        <td>{{ $reportData['residential']['discharged']['blind'] }}</td>
                        <td>{{ $reportData['residential']['discharged']['total'] }}</td>
                    </tr>
                    <tr>
                        <td class="text-left">Left of own accord</td>
                        <td>{{ $reportData['residential']['left']['physically_disabled'] }}</td>
                        <td>{{ $reportData['residential']['left']['slow_learner'] }}</td>
                        <td>{{ $reportData['residential']['left']['deaf'] }}</td>
                        <td>{{ $reportData['residential']['left']['blind'] }}</td>
                        <td>{{ $reportData['residential']['left']['total'] }}</td>
                    </tr>
                    <tr class="total-row">
                        <td class="text-left">Present at end of month</td>
                        <td>{{ $reportData['residential']['present']['physically_disabled'] }}</td>
                        <td>{{ $reportData['residential']['present']['slow_learner'] }}</td>
                        <td>{{ $reportData['residential']['present']['deaf'] }}</td>
                        <td>{{ $reportData['residential']['present']['blind'] }}</td>
                        <td class="highlight-total">{{ $reportData['residential']['present']['total'] }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Day Scholars -->
        <div class="section">
            <div class="section-title">Day Scholars</div>
            <table>
                <thead>
                    <tr>
                        <th>Description</th>
                        <th>Physically Disabled</th>
                        <th>Slow Learner</th>
                        <th>Deaf</th>
                        <th>Blind</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="text-left">Carried over from previous month</td>
                        <td>{{ $reportData['day_scholar']['carried_over']['physically_disabled'] }}</td>
                        <td>{{ $reportData['day_scholar']['carried_over']['slow_learner'] }}</td>
                        <td>{{ $reportData['day_scholar']['carried_over']['deaf'] }}</td>
                        <td>{{ $reportData['day_scholar']['carried_over']['blind'] }}</td>
                        <td>{{ $reportData['day_scholar']['carried_over']['total'] }}</td>
                    </tr>
                    <tr>
                        <td class="text-left">Admitted during the month</td>
                        <td>{{ $reportData['day_scholar']['admitted']['physically_disabled'] }}</td>
                        <td>{{ $reportData['day_scholar']['admitted']['slow_learner'] }}</td>
                        <td>{{ $reportData['day_scholar']['admitted']['deaf'] }}</td>
                        <td>{{ $reportData['day_scholar']['admitted']['blind'] }}</td>
                        <td>{{ $reportData['day_scholar']['admitted']['total'] }}</td>
                    </tr>
                    <tr>
                        <td class="text-left">Discharged after training</td>
                        <td>{{ $reportData['day_scholar']['discharged']['physically_disabled'] }}</td>
                        <td>{{ $reportData['day_scholar']['discharged']['slow_learner'] }}</td>
                        <td>{{ $reportData['day_scholar']['discharged']['deaf'] }}</td>
                        <td>{{ $reportData['day_scholar']['discharged']['blind'] }}</td>
                        <td>{{ $reportData['day_scholar']['discharged']['total'] }}</td>
                    </tr>
                    <tr>
                        <td class="text-left">Left of own accord</td>
                        <td>{{ $reportData['day_scholar']['left']['physically_disabled'] }}</td>
                        <td>{{ $reportData['day_scholar']['left']['slow_learner'] }}</td>
                        <td>{{ $reportData['day_scholar']['left']['deaf'] }}</td>
                        <td>{{ $reportData['day_scholar']['left']['blind'] }}</td>
                        <td>{{ $reportData['day_scholar']['left']['total'] }}</td>
                    </tr>
                    <tr class="total-row">
                        <td class="text-left">Present at end of month</td>
                        <td>{{ $reportData['day_scholar']['present']['physically_disabled'] }}</td>
                        <td>{{ $reportData['day_scholar']['present']['slow_learner'] }}</td>
                        <td>{{ $reportData['day_scholar']['present']['deaf'] }}</td>
                        <td>{{ $reportData['day_scholar']['present']['blind'] }}</td>
                        <td class="highlight-total">{{ $reportData['day_scholar']['present']['total'] }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Page Break -->
        <div class="page-break"></div>

        <!-- Services by Trade -->
        <div class="section">
            <div class="section-title">Services by Trade / Skill</div>
            <table>
                <thead>
                    <tr>
                        <th>Trade / Skill</th>
                        <th>Physically Disabled</th>
                        <th>Slow Learner</th>
                        <th>Deaf & Dumb</th>
                        <th>Blind</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $courseTotals = [];
                        foreach($reportData['courses'] as $course) {
                            $courseTotals[$course->id] = [
                                'name' => $course->name,
                                'physically_disabled' => 0,
                                'slow_learner' => 0,
                                'deaf' => 0,
                                'blind' => 0,
                                'total' => 0
                            ];
                        }

                        foreach($reportData['services'] as $service) {
                            if(isset($courseTotals[$service->course_id])) {
                                $typeName = '';
                                foreach($reportData['types'] as $type) {
                                    if($type->id == $service->typeofd) {
                                        $typeName = strtolower($type->name);
                                        break;
                                    }
                                }

                                if (str_contains($typeName, 'physical')) {
                                    $courseTotals[$service->course_id]['physically_disabled'] += $service->count;
                                } elseif (str_contains($typeName, 'slow') || str_contains($typeName, 'learner')) {
                                    $courseTotals[$service->course_id]['slow_learner'] += $service->count;
                                } elseif (str_contains($typeName, 'deaf') || str_contains($typeName, 'dumb')) {
                                    $courseTotals[$service->course_id]['deaf'] += $service->count;
                                } elseif (str_contains($typeName, 'blind')) {
                                    $courseTotals[$service->course_id]['blind'] += $service->count;
                                }
                                
                                $courseTotals[$service->course_id]['total'] += $service->count;
                            }
                        }

                        $grandTotal = 0;
                    @endphp

                    @foreach($courseTotals as $courseId => $data)
                        @if($data['total'] > 0)
                            <tr>
                                <td class="text-left">{{ $data['name'] }}</td>
                                <td>{{ $data['physically_disabled'] ?: '—' }}</td>
                                <td>{{ $data['slow_learner'] ?: '—' }}</td>
                                <td>{{ $data['deaf'] ?: '—' }}</td>
                                <td>{{ $data['blind'] ?: '—' }}</td>
                                <td>{{ $data['total'] }}</td>
                            </tr>
                            @php $grandTotal += $data['total']; @endphp
                        @endif
                    @endforeach

                    <tr class="total-row">
                        <td class="text-left">Total Placed</td>
                        <td colspan="4" class="text-right">Grand Total:</td>
                        <td class="highlight-total">{{ $grandTotal }}</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Celebration of Events -->
        <div class="section">
            <div class="section-title">Celebration of Events</div>
            <table>
                <thead>
                    <tr>
                        <th>Event</th>
                        <th>Date</th>
                        <th>No. of Participants</th>
                    </tr>
                </thead>
                <tbody>
                    @php $totalEvents = 0; $totalParticipants = 0; @endphp
                    
                    @forelse($reportData['events'] as $event)
                        <tr>
                            <td class="text-left">{{ $event['name'] }}</td>
                            <td>{{ date('d M Y', strtotime($event['date'])) }}</td>
                            <td>{{ $event['participants'] }}</td>
                        </tr>
                        @php 
                            $totalEvents++; 
                            $totalParticipants += $event['participants']; 
                        @endphp
                    @empty
                        <tr>
                            <td colspan="3" class="text-left">No events conducted during this period</td>
                        </tr>
                    @endforelse

                    @if(count($reportData['events']) > 0)
                        <tr class="total-row">
                            <td class="text-left">Total Events: {{ $totalEvents }}</td>
                            <td class="text-right">Total Participants:</td>
                            <td class="highlight-total">{{ $totalParticipants }}</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <!-- Problems & Recommendations -->
        <div class="warning-box">
            <h3>⚠ Urgent Problems & Recommendations</h3>
            <p style="font-size: 10px; margin-bottom: 10px;">
                The following key staff positions have remained <strong>vacant for a very long time</strong>, 
                seriously affecting daily operations and care quality:
            </p>
            <ul>
                <li>Cook</li>
                <li>Steno (Stenographer)</li>
                <li>Assistant</li>
                <li>Junior Instructor (JIC)</li>
                <li>Vocational Training Instructor (VTI)</li>
                <li>Mali (Gardener)</li>
                <li>Sweeper</li>
            </ul>
            <p style="font-size: 10px; font-weight: bold; text-decoration: underline;">
                These vacant seats must be filled on highest priority basis to restore normal functioning 
                and ensure proper care & training of residents.
            </p>
            <div class="signature">
                <strong>{{ $reportData['user']->name ?? 'Superintendent' }}</strong><br>
                Home for Disabled – Nashaman {{ $reportData['district_name'] }}
            </div>
        </div>

    </div>
</body>
</html>