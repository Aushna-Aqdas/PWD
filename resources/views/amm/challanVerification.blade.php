<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Verify Your Challan - Building Control Authority</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700&display=swap');

        :root {
            --govt-primary: #1a5f23;
            --govt-secondary: #2e7d32;
            --govt-accent: #4caf50;
            --govt-light: #e8f5e9;
            --danger: #c62828;
            --warning: #f57c00;
            --gray: #6c757d;
        }

        body {
            background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            padding: 2rem 0;
            position: relative;
        }

        body::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: radial-gradient(circle at 20% 80%, rgba(26,95,35,0.1) 0%, transparent 50%),
                        radial-gradient(circle at 80% 20%, rgba(76,175,80,0.08) 0%, transparent 50%);
            pointer-events: none;
        }

        .verify-container {
            max-width: 950px;
            margin: 0 auto;
            background: white;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 15px 50px rgba(26, 95, 35, 0.18);
            border: 4px solid var(--govt-primary);
            position: relative;
            z-index: 1;
        }

        .header {
            background: linear-gradient(135deg, var(--govt-primary), var(--govt-secondary));
            color: white;
            padding: 3rem 2rem;
            text-align: center;
            position: relative;
        }

        .header::after {
            content: '';
            position: absolute;
            bottom: -30px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 100px;
            background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 70%);
            border-radius: 50%;
        }

        .header h1 {
            font-family: 'Poppins', sans-serif;
            font-size: 2.3rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            text-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }

        .header p {
            font-size: 1.1rem;
            opacity: 0.95;
        }

        .form-section {
            padding: 3.5rem 3rem 2.5rem;
            background: #f8fff9;
        }

        .form-label {
            font-weight: 600;
            color: var(--govt-primary);
        }

        .form-control {
            padding: 1rem 1.2rem;
            font-size: 1.1rem;
            border-radius: 12px;
            border: 2px solid #c8e6c9;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--govt-accent);
            box-shadow: 0 0 0 0.25rem rgba(76, 175, 80, 0.15);
        }

        .btn-verify {
            background: linear-gradient(135deg, var(--govt-accent), var(--govt-secondary));
            border: none;
            padding: 1rem 3rem;
            font-size: 1.2rem;
            font-weight: 600;
            border-radius: 12px;
            color: white;
            box-shadow: 0 6px 20px rgba(76, 175, 80, 0.3);
            transition: all 0.3s ease;
        }

        .btn-verify:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(76, 175, 80, 0.4);
        }

        .results-section {
            padding: 0 3rem 3rem;
            display: none;
        }

        .result-header {
            background: linear-gradient(135deg, var(--govt-light), #c8e6c9);
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            text-align: center;
            border-left: 6px solid var(--govt-primary);
        }

        .challan-card {
            background: white;
            border: 2px solid #c8e6c9;
            border-left: 6px solid var(--govt-primary);
            border-radius: 14px;
            padding: 1.8rem;
            margin-bottom: 1.5rem;
            transition: all 0.4s ease;
            box-shadow: 0 5px 15px rgba(26,95,35,0.08);
        }

        .challan-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(26,95,35,0.18);
            border-color: var(--govt-accent);
        }

        .challan-id {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--govt-primary);
            font-family: 'Poppins', sans-serif;
        }

        .badge-pending {
            background: linear-gradient(135deg, #fff3e0, #ffe0b2);
            color: var(--warning);
            padding: 0.6rem 1.4rem;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.9rem;
            border: 2px solid var(--warning);
        }

        .fine-amount {
            font-size: 1.6rem;
            font-weight: 800;
            color: var(--danger);
            font-family: 'Poppins', sans-serif;
        }

        .no-results {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--gray);
        }

        .no-results i {
            font-size: 5rem;
            color: #a5d6a7;
            margin-bottom: 1.5rem;
        }

        .no-results h3 {
            color: var(--govt-primary);
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .header h1 { font-size: 1.9rem; }
            .form-section, .results-section { padding: 2rem 1.5rem; }
            .challan-card { padding: 1.5rem; }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="verify-container">
        
        <!-- Header -->
        <div class="header">
            <h1><i class="fas fa-search-dollar me-3"></i>Challan Verification Portal</h1>
            <p>Enter your CNIC and registered mobile number to view all pending building safety challans</p>
        </div>

        <!-- Search Form -->
        <div class="form-section">
            <form id="verifyForm">
                @csrf
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label"><i class="fas fa-id-card me-2"></i>CNIC (13 digits without dashes)</label>
                        <input type="text" name="cnic" class="form-control" placeholder="3520212345671"
                               maxlength="13" inputmode="numeric" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label"><i class="fas fa-mobile-alt me-2"></i>Registered Mobile Number</label>
                        <input type="text" name="phone" class="form-control" placeholder="03451234567"
                               maxlength="11" inputmode="numeric" required>
                    </div>
                </div>

                <div class="text-center mt-5">
                    <button type="submit" class="btn btn-verify">
                        <i class="fas fa-search me-2"></i> Search My Challans
                    </button>
                </div>
            </form>
        </div>

        <!-- Results Area -->
        <div class="results-section" id="resultsSection">
            <div class="result-header">
                <h4 id="resultTitle" class="mb-0">
                    <i class="fas fa-spinner fa-spin me-2"></i> Searching for pending challans...
                </h4>
            </div>
            <div id="challansList"></div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    // Auto-clean inputs (only digits)
    $('input[name="cnic"], input[name="phone"]').on('input', function() {
        this.value = this.value.replace(/\D/g, '');
    });

    $('#verifyForm').on('submit', function(e) {
        e.preventDefault();

        const cnic = $('input[name="cnic"]').val().trim();
        const phone = $('input[name="phone"]').val().trim();

        if (cnic.length !== 13) {
            alert('Please enter a valid 13-digit CNIC');
            return;
        }
        if (phone.length !== 11 || !phone.startsWith('03')) {
            alert('Please enter a valid 11-digit mobile number starting with 03');
            return;
        }

        $.ajax({
            url: '{{ route("challan.verify") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                cnic: cnic,
                phone: phone
            },
            beforeSend: function() {
                $('#resultsSection').fadeOut(200);
                $('#resultTitle').html('<i class="fas fa-spinner fa-spin me-2"></i> Searching in database...');
            },
          success: function(res) {
    let html = '';

    if (res.buildings && res.buildings.length > 0) {
        // Title
        $('#resultTitle').html(
            `<i class="fas fa-list text-success me-2"></i> 
             Found ${res.buildings.length} Record(s)`
        );

        res.buildings.forEach(b => {
            const building = b.building;
            const date = new Date(building.created_at).toLocaleDateString('en-GB', {
                day: 'numeric', month: 'long', year: 'numeric'
            });

            let statusBadge, btnText, btnClass, icon, redirectUrl, isDisabled;

                 if (b.is_report) {
                // REPORT GENERATED (1st Visit)
                statusBadge = 'REPORT GENERATED';
                btnText     = 'View Report';
                btnClass    = 'btn-info text-white';
                icon        = 'fa-file-alt';
                redirectUrl = `/public-report/${b.status_id}`; 
                isDisabled  =   false; 
            } else if (b.is_pending) {
                // PENDING
                statusBadge = 'PENDING REVIEW';
                btnText     = 'Under Review';
                btnClass    = 'btn-secondary';
                icon        = 'fa-hourglass-half';
                redirectUrl = '#';
                isDisabled  = true;
            } else if (b.eligible_for_certificate) {
                // CERTIFICATE APPROVED
                statusBadge = 'ELIGIBLE';
                btnText     = 'View Certificate';
                btnClass    = 'btn-success';
                icon        = 'fa-file-certificate';
                redirectUrl = `/accessibility-certificate/${building.id}`;
                isDisabled  = false;
            } else {
                // CHALLAN APPROVED
                statusBadge = 'UNPAID';
                btnText     = 'View & Pay Challan';
                btnClass    = 'btn-warning';
                icon        = 'fa-eye';
                redirectUrl = `/challan/${building.id}`;
                isDisabled  = false;
            }

            const certNumber = b.certificate_number || 'Not generated yet';

            // Badge color 
            const badgeStyle = b.is_pending
                ? 'background: linear-gradient(135deg, #fff3e0, #ffe0b2); color: #f57c00; border: 2px solid #f57c00;'
                : '';

            html += `
            <div class="challan-card">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                    <div class="flex-grow-1">
                        <div class="challan-id">#${building.id} – ${building.buildingname}</div>
                        <p class="mb-2 mt-2">
                            <i class="fas fa-map-marker-alt text-danger me-2"></i>
                            ${building.buildingaddress}
                        </p>
                        <small class="text-muted">
                            <i class="fas fa-calendar me-1"></i> Issued on ${date}
                            • ${building.buildingtype || 'Commercial/Residential'}
                        </small>
                        ${b.is_pending ? `
                            <div class="mt-2">
                                <span class="badge bg-warning text-dark">
                                    <i class="fas fa-hourglass-half me-1"></i>
                                    Under Director Review
                                </span>
                            </div>
                        ` : b.eligible_for_certificate ? `
                            <div class="mt-2">
                                <span class="badge bg-success">Eligible for Certificate</span>
                                <div class="mt-1">
                                    <small class="text-muted">
                                        <i class="fas fa-certificate me-1" style="color: #1a5f23;"></i>
                                        Certificate No: <strong style="color: #1a5f23;">${certNumber}</strong>
                                    </small>
                                </div>
                            </div>
                        ` : `
                            <div class="mt-2">
                                <span class="badge bg-danger">Not Eligible for Certificate</span>
                            </div>
                        `}
                    </div>
                    
                    <div class="text-end">
                        <span class="badge-pending d-block mb-3" style="${badgeStyle}">${statusBadge}</span>
                        ${!b.is_pending ? `
                            <div class="fine-amount">PKR ${parseFloat(b.total_fine || 0).toLocaleString()}</div>
                        ` : ''}
                        ${isDisabled 
                            ? `<button class="btn ${btnClass} mt-3 px-4" disabled>
                                 <i class="fas ${icon} me-2"></i>${btnText}
                               </button>`
                            : `<a href="${redirectUrl}" target="_blank" class="btn ${btnClass} mt-3 px-4">
                                 <i class="fas ${icon} me-2"></i>${btnText}
                               </a>`
                        }
                    </div>
                </div>
            </div>`;
        });
    } else {
        $('#resultTitle').html('<i class="fas fa-check-circle text-success me-2"></i> No Records Found');
        html = `
        <div class="no-results">
            <i class="fas fa-thumbs-up"></i>
            <h3>No Records Found</h3>
            <p class="lead">No building assessments found against your CNIC and mobile number.</p>
        </div>`;
    }

    $('#challansList').html(html);
    $('#resultsSection').fadeIn(600);
 },                                       
    error: function(xhr) {                   
        console.error('Verification failed:', xhr);
        $('#resultTitle').html('<i class="fas fa-times-circle text-danger me-2"></i> Search Failed');
        $('#challansList').html(`
            <div class="alert alert-danger text-center">
                <i class="fas fa-exclamation-triangle me-2"></i>
                Unable to process your request. Please try again later.
            </div>
        `);
        $('#resultsSection').fadeIn();
    }
        });
    });
});
</script>

</body>
</html>
