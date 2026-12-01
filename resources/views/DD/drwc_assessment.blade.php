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
                        <!-- Header Section -->
                        <div class="text-center mb-4">
                            <h1 class="assessment-title">
                                <i class="fas fa-user-check mr-2"></i> Applicant Assessment
                            </h1>
                            <p class="text-muted">Review the applicant's details and attachments below</p>
                        </div>

                        <!-- Main Card -->
                        <div class="card shadow-sm border-0">
                            <div class="card-header bg-teal">
                                <h5 class="mb-0 text-black"><i class="fas fa-info-circle mr-2"></i> Applicant Details</h5>
                            </div>
                            <div class="card-body p-4">
                                <!-- Two-Column Applicant Details -->
                                <div class="row">
                                    <!-- Left Column -->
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
                                    <!-- Right Column -->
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
                                                    <th><i class="fas fa-user-tie mr-2"></i> Verifier Name</th>
                                                    <td>{{ $combined['verifier_name'] ?? 'Not Available' }}</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-thumbs-up mr-2"></i> NAC Approval</th>
                                                    <td>{{ $combined['nac_status'] ?? 'Not Available' }}</td>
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

                                <!-- Appeals/Grievances Section -->
                                <div class="card mt-4 shadow-sm border-0">
                                    <div class="card-header bg-teal">
                                        <h5 class="mb-0 text-black"><i class="fas fa-balance-scale mr-2"></i> Appeals/Grievances Management</h5>
                                    </div>
                                    <div class="card-body p-4">
                                        <table class="table table-bordered custom-table">
                                            <tbody>
                                                <tr>
                                                    <th><i class="fas fa-inbox mr-2"></i> Total Appeals/Grievances Received</th>
                                                    <td>{{ $combined['drwc_total_appeals_received'] ?? 0 }}</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-check-square mr-2"></i> Appeals Addressed and Referred</th>
                                                    <td>{{ $combined['drwc_appeals_addressed_referred'] ?? 0 }}</td>
                                                </tr>
                                                <tr>
                                                    <th><i class="fas fa-comment mr-2"></i> Remarks</th>
                                                    <td>{{ $combined['drwc_appeals_remarks'] ?? 'No Remarks' }}</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>

                                <!-- Attachments Card -->
                                <div class="card mt-4 shadow-sm border-0">
                                    <div class="card-header bg-teal">
                                        <h5 class="mb-0 text-black"><i class="fas fa-paperclip mr-2"></i> Attachments</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-4 mb-3">
                                                <button class="btn btn-attachment btn-block" data-toggle="modal" data-target="#cnicfrontModal">
                                                    <i class="fas fa-id-card-alt mr-2"></i> CNIC Front
                                                </button>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <button class="btn btn-attachment btn-block" data-toggle="modal" data-target="#cnicbackModal">
                                                    <i class="fas fa-id-card-alt mr-2"></i> CNIC Back
                                                </button>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <button class="btn btn-attachment btn-block" data-toggle="modal" data-target="#bformModal">
                                                    <i class="fas fa-file-alt mr-2"></i> B-Form
                                                </button>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <button class="btn btn-attachment btn-block" data-toggle="modal" data-target="#attestedAttachmentModal">
                                                    <i class="fas fa-stamp mr-2"></i> Attested Attachment
                                                </br>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <button class="btn btn-attachment btn-block" data-toggle="modal" data-target="#experienceLetterModal">
                                                    <i class="fas fa-briefcase mr-2"></i> Experience Letter
                                                </button>
                                            </div>
                                            <div class="col-md-4 mb-3">
                                                <button class="btn btn-attachment btn-block" data-toggle="modal" data-target="#applicantPicModal">
                                                    <i class="fas fa-user mr-2"></i> Applicant Picture
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Back Button -->
                                <div class="text-center mt-4">
                                    <a href="{{ route('drwc') }}" class="btn btn-back">
                                        <i class="fas fa-arrow-left mr-2"></i> Back to Approved Applicants
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal for CNIC Front -->
                <div class="modal fade" id="cnicfrontModal" tabindex="-1" role="dialog" aria-labelledby="cnicfrontModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header bg-teal">
                                <h5 class="modal-title text-black" id="cnicfrontModalLabel"><i class="fas fa-id-card-alt mr-2"></i> CNIC Front</h5>
                                <button type="button" class="close text-black" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                </button>
                            </div>
                            <div class="modal-body text-center">
                                @if($combined['cnicfront'])
                                    <img src="{{ asset('storage/' . $combined['cnicfront']) }}" class="img-fluid attachment-img" alt="CNIC Front">
                                @else
                                    <p class="text-muted"><i class="fas fa-exclamation-circle mr-2"></i> No CNIC Front attachment available.</p>
                                @endif
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-times mr-2"></i> Close</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal for CNIC Back -->
                <div class="modal fade" id="cnicbackModal" tabindex="-1" role="dialog" aria-labelledby="cnicbackModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header bg-teal">
                                <h5 class="modal-title text-black" id="cnicbackModalLabel"><i class="fas fa-id-card-alt mr-2"></i> CNIC Back</h5>
                                <button type="button" class="close text-black" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                </button>
                            </div>
                            <div class="modal-body text-center">
                                @if($combined['cnicback'])
                                    <img src="{{ asset('storage/' . $combined['cnicback']) }}" class="img-fluid attachment-img" alt="CNIC Back">
                                @else
                                    <p class="text-muted"><i class="fas fa-exclamation-circle mr-2"></i> No CNIC Back attachment available.</p>
                                @endif
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-times mr-2"></i> Close</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal for B-Form -->
                <div class="modal fade" id="bformModal" tabindex="-1" role="dialog" aria-labelledby="bformModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header bg-teal">
                                <h5 class="modal-title text-black" id="bformModalLabel"><i class="fas fa-file-alt mr-2"></i> B-Form</h5>
                                <button type="button" class="close text-black" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                </button>
                            </div>
                            <div class="modal-body text-center">
                                @if($combined['bform'])
                                    <img src="{{ asset('storage/' . $combined['bform']) }}" class="img-fluid attachment-img" alt="B-Form">
                                @else
                                    <p class="text-muted"><i class="fas fa-exclamation-circle mr-2"></i> No B-Form attachment available.</p>
                                @endif
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-times mr-2"></i> Close</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal for Attested Attachment -->
                <div class="modal fade" id="attestedAttachmentModal" tabindex="-1" role="dialog" aria-labelledby="attestedAttachmentModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header bg-teal">
                                <h5 class="modal-title text-black" id="attestedAttachmentModalLabel"><i class="fas fa-stamp mr-2"></i> Attested Attachment</h5>
                                <button type="button" class="close text-black" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                </button>
                            </div>
                            <div class="modal-body text-center">
                                @if($combined['attestedAttachment'])
                                    <img src="{{ asset('storage/' . $combined['attestedAttachment']) }}" class="img-fluid attachment-img" alt="Attested Attachment">
                                @else
                                    <p class="text-muted"><i class="fas fa-exclamation-circle mr-2"></i> No Attested Attachment available.</p>
                                @endif
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-times mr-2"></i> Close</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal for Experience Letter -->
                <div class="modal fade" id="experienceLetterModal" tabindex="-1" role="dialog" aria-labelledby="experienceLetterModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header bg-teal">
                                <h5 class="modal-title text-black" id="experienceLetterModalLabel"><i class="fas fa-briefcase mr-2"></i> Experience Letter</h5>
                                <button type="button" class="close text-black" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                </button>
                            </div>
                            <div class="modal-body text-center">
                                @if($combined['experienceLetter'])
                                    <img src="{{ asset('storage/' . $combined['experienceLetter']) }}" class="img-fluid attachment-img" alt="Experience Letter">
                                @else
                                    <p class="text-muted"><i class="fas fa-exclamation-circle mr-2"></i> No Experience Letter attachment available.</p>
                                @endif
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-times mr-2"></i> Close</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Modal for Applicant Picture -->
                <div class="modal fade" id="applicantPicModal" tabindex="-1" role="dialog" aria-labelledby="applicantPicModalLabel" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <div class="modal-header bg-teal">
                                <h5 class="modal-title text-black" id="applicantPicModalLabel"><i class="fas fa-user mr-2"></i> Applicant Picture</h5>
                                <button type="button" class="close text-black" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">×</span>
                                </button>
                            </div>
                            <div class="modal-body text-center">
                                @if($combined['applicant_pic'])
                                    <img src="{{ asset('storage/' . $combined['applicant_pic']) }}" class="img-fluid attachment-img" alt="Applicant Picture">
                                @else
                                    <p class="text-muted"><i class="fas fa-exclamation-circle mr-2"></i> No Applicant Picture available.</p>
                                @endif
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal"><i class="fas fa-times mr-2"></i> Close</button>
                            </div>
                        </div>
                    </div>
                </div>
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
