<div class="container-fluid py-4">
    <!-- Move these to your main layout <head> if possible -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <!-- Date Filter + PDF Export Controls -->
    <div class="card shadow mb-4 border-0">
        <div class="card-body">
            <div class="row align-items-end">
                <!-- Date Range Filter -->
                <div class="col-md-5">
                    <form method="GET" action="{{ url()->current() }}" class="form-inline">
                        <div class="row g-3">
                            <div class="col-auto">
                                <label class="form-label mb-1 small fw-bold">Start Date</label>
                                <input type="date" name="start_date" class="form-control" 
                                       value="{{ request('start_date', $reportData['start_date']) }}" required>
                            </div>
                            <div class="col-auto">
                                <label class="form-label mb-1 small fw-bold">End Date</label>
                                <input type="date" name="end_date" class="form-control" 
                                       value="{{ request('end_date', $reportData['end_date']) }}" required>
                            </div>
                            <div class="col-auto align-self-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-filter me-1"></i> Filter
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- PDF Export Button -->
                <div class="col-md-7 text-md-end mt-3 mt-md-0">
                    <a href="{{ route('report.pdf', [
                        'start_date' => request('start_date'),
                        'end_date'   => request('end_date')
                    ]) }}" class="btn btn-danger btn-lg shadow" target="_blank">
                        <i class="fas fa-file-pdf me-2"></i> Download PDF Report
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Report Card -->
    <div class="card shadow-lg border-0" style="border-radius: 12px; overflow: hidden;">
        
        <!-- Header -->
        <div class="card-header bg-gradient-primary text-white py-4 text-center" 
             style="background: linear-gradient(135deg, #0d6efd 0%, #0b5ed7 100%);">
            <h3 class="mb-1 fw-bold">
                <i class="fas fa-chart-line me-2"></i>
                Monthly Progress Report
            </h3>
            <h5 class="mb-0 opacity-85">
                Centre for Disabled (NASHEMAN) – {{ $reportData['district_name'] }}
            </h5>
            <small class="d-block mt-2 opacity-75">
                Reported Period: {{ $reportData['month_name'] }}
            </small>
        </div>

        <div class="card-body p-4 p-md-5">

            <!-- Officer & Institution Information -->
            <div class="mb-5">
                <h4 class="text-primary mb-3 border-bottom pb-2">
                    <i class="fas fa-info-circle me-2"></i>Institution Details
                </h4>
                <div class="row g-3">
                    @php
                        $info = [
                            ['label' => 'Date of Establishment',     'value' => 'July 1989'],
                            ['label' => 'Name of Officer',           'value' => $reportData['user']->name ?? 'N/A'],
                            ['label' => 'Office Phone',              'value' => $reportData['user']->office_phone ?? 'N/A'],
                            ['label' => 'Mobile Number',             'value' => $reportData['user']->phone ?? $reportData['user']->mobile ?? 'N/A'],
                            ['label' => 'Email Address',             'value' => $reportData['user']->email ?? 'N/A'],
                            ['label' => 'District',                  'value' => $reportData['district_name'] ?? 'N/A'],
                            ['label' => 'Date of Posting (Present)', 'value' => $reportData['user']->created_at ? date('F d, Y', strtotime($reportData['user']->created_at)) : 'N/A'],
                        ];
                    @endphp

                    @foreach($info as $item)
                        <div class="col-md-6 col-lg-4">
                            <div class="d-flex flex-column p-3 bg-light rounded border">
                                <small class="text-muted fw-semibold">{{ $item['label'] }}</small>
                                <span class="fs-5 fw-medium text-dark mt-1">{{ $item['value'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
                @if($reportData['user']->address)
                <div class="mt-3">
                    <div class="d-flex flex-column p-3 bg-light rounded border">
                        <small class="text-muted fw-semibold">Postal Address</small>
                        <span class="fs-5 fw-medium text-dark mt-1">{{ $reportData['user']->address }}</span>
                    </div>
                </div>
                @endif
            </div>

            <!-- Residential Boarders -->
            <div class="mb-5">
                <h4 class="text-primary mb-3 border-bottom pb-2">
                    <i class="fas fa-bed me-2"></i>Residential Borders 
                </h4>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover align-middle text-center">
                        <thead class="table-primary">
                            <tr>
                                <th>Description</th>
                                <th>Physically Disabled</th>
                                <th>Slow Learner</th>
                                <th>Deaf</th>
                                <th>Blind</th>
                                <th class="bg-info text-white">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-start">Carried over from previous month</td>
                                <td>{{ $reportData['residential']['carried_over']['physically_disabled'] }}</td>
                                <td>{{ $reportData['residential']['carried_over']['slow_learner'] }}</td>
                                <td>{{ $reportData['residential']['carried_over']['deaf'] }}</td>
                                <td>{{ $reportData['residential']['carried_over']['blind'] }}</td>
                                <td class="fw-bold">{{ $reportData['residential']['carried_over']['total'] }}</td>
                            </tr>
                            <tr>
                                <td class="text-start">Admitted during the month</td>
                                <td>{{ $reportData['residential']['admitted']['physically_disabled'] }}</td>
                                <td>{{ $reportData['residential']['admitted']['slow_learner'] }}</td>
                                <td>{{ $reportData['residential']['admitted']['deaf'] }}</td>
                                <td>{{ $reportData['residential']['admitted']['blind'] }}</td>
                                <td class="fw-bold">{{ $reportData['residential']['admitted']['total'] }}</td>
                            </tr>
                            <tr>
                                <td class="text-start">Discharged after training</td>
                                <td>{{ $reportData['residential']['discharged']['physically_disabled'] }}</td>
                                <td>{{ $reportData['residential']['discharged']['slow_learner'] }}</td>
                                <td>{{ $reportData['residential']['discharged']['deaf'] }}</td>
                                <td>{{ $reportData['residential']['discharged']['blind'] }}</td>
                                <td class="fw-bold">{{ $reportData['residential']['discharged']['total'] }}</td>
                            </tr>
                            <tr>
                                <td class="text-start">Left of own accord</td>
                                <td>{{ $reportData['residential']['left']['physically_disabled'] }}</td>
                                <td>{{ $reportData['residential']['left']['slow_learner'] }}</td>
                                <td>{{ $reportData['residential']['left']['deaf'] }}</td>
                                <td>{{ $reportData['residential']['left']['blind'] }}</td>
                                <td class="fw-bold text-warning">{{ $reportData['residential']['left']['total'] }}</td>
                            </tr>
                            <tr class="table-active fw-bold">
                                <td class="text-start">Present at end of month</td>
                                <td>{{ $reportData['residential']['present']['physically_disabled'] }}</td>
                                <td>{{ $reportData['residential']['present']['slow_learner'] }}</td>
                                <td>{{ $reportData['residential']['present']['deaf'] }}</td>
                                <td>{{ $reportData['residential']['present']['blind'] }}</td>
                                <td class="bg-success text-white">{{ $reportData['residential']['present']['total'] }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Day Scholars -->
            <div class="mb-5">
                <h4 class="text-primary mb-3 border-bottom pb-2">
                    <i class="fas fa-user-graduate me-2"></i>Day Scholars
                </h4>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover align-middle text-center">
                        <thead class="table-primary">
                            <tr>
                                <th>Description</th>
                                <th>Physically Disabled</th>
                                <th>Slow Learner</th>
                                <th>Deaf</th>
                                <th>Blind</th>
                                <th class="bg-info text-white">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="text-start">Carried over from previous month</td>
                                <td>{{ $reportData['day_scholar']['carried_over']['physically_disabled'] }}</td>
                                <td>{{ $reportData['day_scholar']['carried_over']['slow_learner'] }}</td>
                                <td>{{ $reportData['day_scholar']['carried_over']['deaf'] }}</td>
                                <td>{{ $reportData['day_scholar']['carried_over']['blind'] }}</td>
                                <td class="fw-bold">{{ $reportData['day_scholar']['carried_over']['total'] }}</td>
                            </tr>
                            <tr>
                                <td class="text-start">Admitted during the month</td>
                                <td>{{ $reportData['day_scholar']['admitted']['physically_disabled'] }}</td>
                                <td>{{ $reportData['day_scholar']['admitted']['slow_learner'] }}</td>
                                <td>{{ $reportData['day_scholar']['admitted']['deaf'] }}</td>
                                <td>{{ $reportData['day_scholar']['admitted']['blind'] }}</td>
                                <td class="fw-bold">{{ $reportData['day_scholar']['admitted']['total'] }}</td>
                            </tr>
                            <tr>
                                <td class="text-start">Discharged after training</td>
                                <td>{{ $reportData['day_scholar']['discharged']['physically_disabled'] }}</td>
                                <td>{{ $reportData['day_scholar']['discharged']['slow_learner'] }}</td>
                                <td>{{ $reportData['day_scholar']['discharged']['deaf'] }}</td>
                                <td>{{ $reportData['day_scholar']['discharged']['blind'] }}</td>
                                <td class="fw-bold">{{ $reportData['day_scholar']['discharged']['total'] }}</td>
                            </tr>
                            <tr>
                                <td class="text-start">Left of own accord</td>
                                <td>{{ $reportData['day_scholar']['left']['physically_disabled'] }}</td>
                                <td>{{ $reportData['day_scholar']['left']['slow_learner'] }}</td>
                                <td>{{ $reportData['day_scholar']['left']['deaf'] }}</td>
                                <td>{{ $reportData['day_scholar']['left']['blind'] }}</td>
                                <td class="fw-bold text-warning">{{ $reportData['day_scholar']['left']['total'] }}</td>
                            </tr>
                            <tr class="table-active fw-bold">
                                <td class="text-start">Present at end of month</td>
                                <td>{{ $reportData['day_scholar']['present']['physically_disabled'] }}</td>
                                <td>{{ $reportData['day_scholar']['present']['slow_learner'] }}</td>
                                <td>{{ $reportData['day_scholar']['present']['deaf'] }}</td>
                                <td>{{ $reportData['day_scholar']['present']['blind'] }}</td>
                                <td class="bg-success text-white">{{ $reportData['day_scholar']['present']['total'] }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Services by Trade -->
            <div class="mb-5">
                <h4 class="text-primary mb-3 border-bottom pb-2">
                    <i class="fas fa-briefcase me-2"></i>Services 
                </h4>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover">
                        <thead class="table-primary">
                            <tr>
                                <th>Trade / Skill</th>
                                <th>Physically Disabled</th>
                                <th>Slow Learner</th>
                                <th>Deaf & Dumb</th>
                                <th>Blind</th>
                                <th class="bg-info text-white">Total</th>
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
                                        <td>{{ $data['name'] }}</td>
                                        <td>{{ $data['physically_disabled'] ?: '—' }}</td>
                                        <td>{{ $data['slow_learner'] ?: '—' }}</td>
                                        <td>{{ $data['deaf'] ?: '—' }}</td>
                                        <td>{{ $data['blind'] ?: '—' }}</td>
                                        <td class="fw-bold">{{ $data['total'] }}</td>
                                    </tr>
                                    @php $grandTotal += $data['total']; @endphp
                                @endif
                            @endforeach

                            <tr class="table-active fw-bold">
                                <td>Total Placed</td>
                                <td colspan="4" class="text-center bg-success text-white fs-5">{{ $grandTotal }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Celebration of Events -->
            <div class="mb-5">
                <h4 class="text-primary mb-3 pb-2 border-bottom">
                    <i class="fas fa-calendar-check me-2"></i> Celebration of Events
                </h4>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover text-center align-middle">
                        <thead class="table-primary">
                            <tr>
                                <th rowspan="2" class="align-middle">Event</th>
                                <th colspan="2">Details</th>
                            </tr>
                            <tr>
                                <th>Date</th>
                                <th>No. of Participants</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $totalEvents = 0; $totalParticipants = 0; @endphp
                            
                            @forelse($reportData['events'] as $event)
                                <tr>
                                    <td class="text-start">{{ $event['name'] }}</td>
                                    <td>{{ date('d M Y', strtotime($event['date'])) }}</td>
                                    <td>{{ $event['participants'] }}</td>
                                </tr>
                                @php 
                                    $totalEvents++; 
                                    $totalParticipants += $event['participants']; 
                                @endphp
                            @empty
                                <tr>
                                    <td colspan="3" class="text-muted">No events conducted during this period</td>
                                </tr>
                            @endforelse

                            @if(count($reportData['events']) > 0)
                                <tr class="table-active fw-bold">
                                    <td class="text-start">Total Events</td>
                                    <td>{{ $totalEvents }}</td>
                                    <td class="bg-success text-white">{{ $totalParticipants }}</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Problems & Recommendations -->
            <div class="alert alert-warning border-warning shadow-lg p-4" role="alert" style="border-radius: 12px;">
                <div class="d-flex">
                    <!-- Icon -->
                    <div class="flex-shrink-0 me-4">
                        <i class="fas fa-exclamation-triangle fa-3x text-warning"></i>
                    </div>

                    <!-- Content -->
                    <div class="flex-grow-1">
                        <h4 class="alert-heading fw-bold text-danger mb-3">
                            Urgent Problems & Recommendations
                        </h4>

                        <p class="lead mb-3">
                            The following key staff positions have remained <strong>vacant for a very long time</strong>, seriously affecting daily operations and care quality:
                        </p>

                        <ul class="list-unstyled mb-3">
                            <li><i class="fas fa-times-circle text-danger me-2"></i>Cook</li>
                            <li><i class="fas fa-times-circle text-danger me-2"></i>Steno (Stenographer)</li>
                            <li><i class="fas fa-times-circle text-danger me-2"></i>Assistant</li>
                            <li><i class="fas fa-times-circle text-danger me-2"></i>Junior Instructor (JIC)</li>
                            <li><i class="fas fa-times-circle text-danger me-2"></i>Vocational Training Instructor (VTI)</li>
                            <li><i class="fas fa-times-circle text-danger me-2"></i>Mali (Gardener)</li>
                            <li><i class="fas fa-times-circle text-danger me-2"></i>Sweeper</li>
                        </ul>

                        <p class="fw-bold text-danger mb-4">
                            <u>These vacant seats must be filled on highest priority basis</u> to restore normal functioning and ensure proper care & training of residents.
                        </p>

                        <!-- Signature -->
                        <div class="text-end fst-italic text-secondary mt-4">
                            <strong class="d-block">{{ $reportData['user']->name ?? 'Superintendent' }}</strong>
                            <small>Home for Disabled – Nashaman {{ $reportData['district_name'] }}</small>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Scripts – move to layout footer -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</div>