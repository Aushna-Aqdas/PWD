<x-app-layout>
    <x-slot name="header"></x-slot>

    @section('content')

        <head>
            <meta charset="UTF-8" />
            <meta name="viewport" content="width=device-width, initial-scale=1.0" />
            <title>Applicant Assessment</title>
            <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" />
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
            <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
            <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
            <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
        </head>

        <body>
            <div class="container mt-5 mb-5">
                <div class="row justify-content-center">
                    <div class="col-md-12">
                        <div class="text-center mb-4">
                            <h1 class="assessment-title">
                                <i class="fas fa-user-check mr-2"></i> Applicant Assessment
                            </h1>
                            <p class="text-muted">Review the applicant's details and attachments below</p>
                        </div>

                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-teal">
                                <h5 class="mb-0 text-black"><i class="fas fa-info-circle mr-2"></i> Applicant Details</h5>
                            </div>
                            <div class="card-body p-4">
                                <div class="row">
                                    <div class="col-md-6">
                                        <table class="table table-bordered custom-table">
                                            <tbody>
                                                <tr>
                                                    <th><i class="fas fa-user mr-2"></i> Name</th>
                                                    <td>{{ $combined['name'] }}</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-id-card mr-2"></i> CNIC</th>
                                                    <td>{{ $combined['cnic'] }}</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-phone mr-2"></i> Phone</th>
                                                    <td>{{ $combined['phone'] }}</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-envelope mr-2"></i> Email</th>
                                                    <td>{{ $combined['email'] }}</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-map-marker-alt mr-2"></i> District</th>
                                                    <td>{{ $combined['district'] }}</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-map-marked-alt mr-2"></i> Tehsil</th>
                                                    <td>{{ $combined['tehsil'] }}</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-info mr-2"></i> Source</th>
                                                    <td>{{ $combined['source'] ?? 'Not Specified' }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="col-md-6">
                                        <table class="table table-bordered custom-table">
                                            <tbody>
                                                <tr>
                                                    <th><i class="fas fa-wheelchair mr-2"></i> Device Applied</th>
                                                    <td>{{ $combined['device_name'] ?? 'Not Available' }}</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-check-circle mr-2"></i> Verification Status</th>
                                                    <td>{{ $combined['verification_status'] ?? 'Not Verified' }}</td>
                                                </tr>
                                                 <tr>
                                                    <th><i class="fas fa-check-circle mr-2"></i> AD Remarks</th>
                                                    <td>{{ $combined['remarks'] ?? 'N/A' }}</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-user-tie mr-2"></i> Verifier Name</th>
                                                    <td>{{ $combined['verifier_name'] ?? 'Not Available' }}</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-thumbs-up mr-2"></i> DD Approval</th>
                                                    <td>{{ $combined['dd_approval'] ?? 'Not Available' }}</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-comment mr-2"></i> Application Remarks</th>
                                                    <td>{{ $combined['application_remarks'] ?? 'No Remarks' }}</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-calendar-alt mr-2"></i> Assign Date</th>
                                                    <td>{{ $combined['assignDate'] ?? 'Not Assigned' }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <div class="card mt-4 shadow-sm border-0">
                                    <div class="card-header bg-teal">
                                        <h5 class="mb-0 text-black"><i class="fas fa-paperclip mr-2"></i> Attachments</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            @foreach ([
            ['id' => 'cnicfront', 'label' => 'CNIC Front', 'icon' => 'fa-id-card-alt'],
            ['id' => 'cnicback', 'label' => 'CNIC Back', 'icon' => 'fa-id-card-alt'],
            ['id' => 'bform', 'label' => 'B-Form', 'icon' => 'fa-file-alt'],
            ['id' => 'attestedAttachment', 'label' => 'Attested Attachment', 'icon' => 'fa-stamp'],
            ['id' => 'experienceLetter', 'label' => 'Experience Letter', 'icon' => 'fa-briefcase'],
            ['id' => 'applicant_pic', 'label' => 'Applicant Picture', 'icon' => 'fa-user'],
            ['id' => 'applicant_certificate', 'label' => 'Medical Certificate', 'icon' => 'fa-certificate'], // Added this
        ] as $attachment)
                                                <div class="col-md-4 mb-3">
                                                    <button class="btn btn-attachment btn-block" data-toggle="modal"
                                                        data-target="#{{ $attachment['id'] }}Modal">
                                                        <i class="fas {{ $attachment['icon'] }} mr-2"></i>
                                                        {{ $attachment['label'] }}
                                                    </button>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>

                                <div class="text-center mt-4">
                                    <a href="{{ route('nac') }}" class="btn btn-back">
                                        <i class="fas fa-arrow-left mr-2"></i> Back to Approved Applicants
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @foreach ([
            ['id' => 'cnicfront', 'label' => 'CNIC Front', 'icon' => 'fa-id-card-alt'],
            ['id' => 'cnicback', 'label' => 'CNIC Back', 'icon' => 'fa-id-card-alt'],
            ['id' => 'bform', 'label' => 'B-Form', 'icon' => 'fa-file-alt'],
            ['id' => 'attestedAttachment', 'label' => 'Attested Attachment', 'icon' => 'fa-stamp'],
            ['id' => 'experienceLetter', 'label' => 'Experience Letter', 'icon' => 'fa-briefcase'],
            ['id' => 'applicant_pic', 'label' => 'Applicant Picture', 'icon' => 'fa-user'],
            ['id' => 'applicant_certificate', 'label' => 'Medical Certificate', 'icon' => 'fa-certificate'], // Added this
        ] as $attachment)
                    <div class="modal fade" id="{{ $attachment['id'] }}Modal" tabindex="-1" role="dialog"
                        aria-labelledby="{{ $attachment['id'] }}ModalLabel" aria-hidden="true">
                        <div class="modal-dialog modal-lg" role="document">
                            <div class="modal-content">
                                <div class="modal-header bg-teal">
                                    <h5 class="modal-title text-black" id="{{ $attachment['id'] }}ModalLabel">
                                        <i class="fas {{ $attachment['icon'] }} mr-2"></i> {{ $attachment['label'] }}
                                    </h5>
                                    <button type="button" class="close text-black" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">×</span>
                                    </button>
                                </div>
                                <div class="modal-body text-center">
                                    @if (!empty($combined[$attachment['id']]))
                                        <img src="{{ $combined[$attachment['id']] }}" class="img-fluid attachment-img"
                                            alt="{{ $attachment['label'] }}">
                                    @else
                                        <p class="text-muted"><i class="fas fa-exclamation-circle mr-2"></i> No
                                            {{ $attachment['label'] }} available</p>
                                    @endif
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal"><i
                                            class="fas fa-times mr-2"></i> Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </body>
    @endsection

    @push('styles')
        <style>
            body {
                background-color: #365CA3;
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            }

            .container {
                max-width: 1200px;
            }

            .assessment-title {
                color: #ffffff;
                font-weight: 700;
                font-size: 2.5rem;
            }

            .text-muted {
                color: #d1d9e6 !important;
            }

            .card {
                border-radius: 10px;
                background-color: #ffffff;
                box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            }

            .card-header {
                border-top-left-radius: 10px;
                border-top-right-radius: 10px;
                font-weight: 600;
            }

            .bg-teal {
                background-color: #26a69a;
            }

            .text-black {
                color: #000000 !important;
            }

            .custom-table th {
                background-color: #f8f9fa;
                color: #34495e;
                font-weight: 600;
                width: 40%;
                vertical-align: middle;
                padding: 12px;
            }

            .custom-table td {
                background-color: #ffffff;
                color: #2c3e50;
                vertical-align: middle;
                padding: 12px;
            }

            .custom-table tr:hover {
                background-color: #f1f5f9;
            }

            .btn-attachment {
                background-color: #26a69a;
                color: white;
                border: none;
                border-radius: 6px;
                padding: 10px;
                font-weight: 500;
                transition: background-color 0.3s ease;
            }

            .btn-attachment:hover {
                background-color: #1e8e83;
            }

            .btn-back {
                background-color: #34495e;
                color: white;
                border: none;
                border-radius: 6px;
                padding: 12px 20px;
                font-weight: 500;
                transition: background-color 0.3s ease;
            }

            .btn-back:hover {
                background-color: #2c3e50;
            }

            .modal-content {
                border-radius: 8px;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
            }

            .modal-header {
                border-top-left-radius: 8px;
                border-top-right-radius: 8px;
            }

            .attachment-img {
                max-width: 100%;
                height: auto;
                border-radius: 6px;
                border: 1px solid #dee2e6;
            }

            .text-muted i {
                color: #6c757d;
            }

            .btn-secondary {
                background-color: #6c757d;
                border: none;
                border-radius: 6px;
                padding: 8px 16px;
                transition: background-color 0.3s ease;
            }

            .btn-secondary:hover {
                background-color: #5a6268;
            }
        </style>
    @endpush
</x-app-layout>
