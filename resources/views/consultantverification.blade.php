<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Consultant Verification</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: #f5f7fb;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .header {
            background-color: #0E3E65;
            color: white;
            padding: 20px 0;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .card {
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 20px;
            border: none;
        }
        .card-header {
            background-color: #0E3E65;
            color: white;
            border-radius: 10px 10px 0 0 !important;
            padding: 15px 20px;
            font-weight: 600;
        }
        .btn-primary {
            background-color: #0E3E65;
            border-color: #0E3E65;
        }
        .btn-primary:hover {
            background-color: #0a2c4a;
            border-color: #0a2c4a;
        }
        .search-container {
            background-color: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 30px;
        }
        .result-container {
            display: none;
        }
        .highlight {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            border-left: 4px solid #0E3E65;
        }
        .table th {
            background-color: #0E3E65;
            color: white;
        }
        .info-label {
            font-weight: 600;
            color: #0E3E65;
        }
        .footer {
            background-color: #0E3E65;
            color: white;
            padding: 15px 0;
            margin-top: 40px;
        }
        .loading {
            display: none;
            text-align: center;
            padding: 20px;
        }
        .alert-box {
            display: none;
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h2><i class="fas fa-search"></i> Consultant Verification System</h2>
                    <p class="mb-0">Verify user details by CNIC or CRMS number</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <a href="{{ url()->previous() }}" class="btn btn-light"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="search-container">
            <h4 class="mb-4"><i class="fas fa-id-card"></i> Search User</h4>
            <form id="verificationForm">
                <div class="row">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label for="cnic" class="form-label">Enter CNIC or CRMS Number</label>
                            <input type="text" class="form-control form-control-lg" id="cnic" name="cnic"
                                   placeholder="e.g., 3520263268202 or CRMS-12345" required>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">&nbsp;</label>
                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-search"></i> Search
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <div class="loading" id="loading">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2">Searching database, please wait...</p>
        </div>

        <div class="alert alert-danger alert-box" id="errorAlert" role="alert">
            <i class="fas fa-exclamation-circle"></i> <span id="errorMessage"></span>
        </div>

        <div class="result-container" id="resultContainer">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-user"></i> User Details</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="highlight">
                                <p><span class="info-label">CNIC:</span> <span id="userCnic"></span></p>
                                <p><span class="info-label">CRMS:</span> <span id="userCrms"></span></p>
                                <p><span class="info-label">Role:</span> <span id="userRole"></span></p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="highlight">
                                <p><span class="info-label">PCRDP Number:</span> <span id="pcrdpNo"></span></p>
                                <p><span class="info-label">Registration Number:</span> <span id="regNum"></span></p>
                                <p><span class="info-label">Registration:</span> <span id="regn"></span></p>
                            </div>
                        </div>
                    </div>

                    <h5 class="mb-3"><i class="fas fa-database"></i> Database References</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th>Model Type</th>
                                    <th>DocForm Pwdpinfos ID</th>
                                    <th>Assessment Pwdpinfos ID</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td id="modelType"></td>
                                    <td id="docformPwdpinfosId"></td>
                                    <td id="assessmentPwdpinfosId"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="text-center mt-4">
                <button class="btn btn-primary" id="newSearchBtn">
                    <i class="fas fa-redo"></i> New Search
                </button>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Set up CSRF token for AJAX requests
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Handle form submission
            $('#verificationForm').on('submit', function(e) {
                e.preventDefault();

                var cnic = $('#cnic').val().trim();

                if (cnic === '') {
                    showError('Please enter a CNIC or CRMS number');
                    return;
                }

                // Show loading indicator
                $('#loading').show();
                $('#errorAlert').hide();
                $('#resultContainer').hide();

                // Make AJAX call to the backend
                $.ajax({
                    url: '{{ route("consultant.verification.search") }}',
                    method: 'POST',
                    data: {
                        cnic: cnic
                    },
                    success: function(response) {
                        $('#loading').hide();
                        if (response.success) {
                            displayResults(response.data);
                        } else {
                            showError(response.message);
                        }
                    },
                    error: function(xhr) {
                        $('#loading').hide();
                        showError('An error occurred while searching. Please try again.');
                        console.log(xhr.responseText); // Log error details
                    }
                });
            });

            // Handle new search button
            $('#newSearchBtn').on('click', function() {
                $('#resultContainer').hide();
                $('#verificationForm')[0].reset();
            });

            // Function to display results
            function displayResults(data) {
                $('#userCnic').text(data.cnic || 'N/A');
                $('#userCrms').text(data.crms || 'N/A');
                $('#userRole').text(data.role || 'N/A');
                $('#modelType').text(data.model_type || 'N/A');
                $('#docformPwdpinfosId').text(data.docform_pwdpinfos_id || 'N/A');
                $('#pcrdpNo').text(data.pcrdpno || 'N/A');
                $('#assessmentPwdpinfosId').text(data.assessment_pwdpinfos_id || 'N/A');
                $('#regNum').text(data.regnum || 'N/A');
                $('#regn').text(data.regn || 'N/A');

                $('#resultContainer').show();
            }

            // Function to show error message
            function showError(message) {
                $('#errorMessage').text(message);
                $('#errorAlert').show();
            }
        });
    </script>
</body>
</html>
