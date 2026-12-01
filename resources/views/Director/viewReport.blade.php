<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inspection Report - {{ $building->buildingname }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap');

        :root {
            --govt-primary: #1a5f23;
            --govt-secondary: #2e7d32;
            --govt-accent: #4caf50;
            --govt-light: #e8f5e9;
            --govt-dark: #0d3b13;
            --danger-color: #c62828;
            --bg-gradient: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 50%, #a5d6a7 100%);
            --card-shadow: 0 8px 32px rgba(26, 95, 35, 0.12);
        }

        body {
            background: var(--bg-gradient);
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            padding: 2rem 0;
            position: relative;
        }

        .container { position: relative; z-index: 1; }

        .challan-container {
            background: white;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            margin: 0 auto;
            max-width: 1000px;
            overflow: hidden;
            border: 3px solid var(--govt-primary);
        }

        .header {
            background: linear-gradient(135deg, var(--govt-primary) 0%, var(--govt-secondary) 100%);
            color: white;
            padding: 2.5rem 2rem;
            text-align: center;
            border-bottom: 4px solid #ffd700;
        }

        .govt-logo {
            width: 80px; height: 80px;
            background: white;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        }

        .govt-logo i { font-size: 2.5rem; color: var(--govt-primary); }
        
        .challan-title {
            font-family: 'Poppins', sans-serif;
            font-size: 2rem;
            font-weight: 800;
            letter-spacing: 2px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .content-wrapper { padding: 2.5rem; }

        .building-info {
            background: linear-gradient(135deg, var(--govt-light) 0%, #c8e6c9 100%);
            padding: 2rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            border-left: 5px solid var(--govt-primary);
        }

        .building-info h5 {
            color: var(--govt-primary);
            font-weight: 700;
            margin-bottom: 1.25rem;
        }

        .building-info p {
            margin-bottom: 0.9rem;
            color: var(--govt-dark);
            font-weight: 500;
        }

        .building-info i { color: var(--govt-primary); width: 24px; margin-right: 0.5rem; }

        .section-header {
            background: linear-gradient(135deg, var(--danger-color) 0%, #e53935 100%);
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .table-container {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 6px 20px rgba(26, 95, 35, 0.1);
            border: 2px solid #c8e6c9;
            margin-bottom: 2rem;
        }

        .table { margin: 0; font-size: 0.95rem; }
        .table thead th {
            background: #f8fafc;
            color: #475569;
            font-weight: 600;
            padding: 1rem;
            border-bottom: 2px solid #cbd5e1;
        }
        .table tbody td { padding: 1rem; vertical-align: middle; }
        
        .badge-assessment {
            padding: 0.5rem 1rem;
            border-radius: 6px;
            font-weight: 600;
            display: inline-block;
            text-transform: uppercase;
            font-size: 0.8rem;
        }
        .bg-danger { background: #fee2e2; color: #991b1b; border: 1px solid #f87171; }

        .footer-note {
            text-align: center;
            font-size: 0.9rem;
            color: #64748b;
            margin-top: 2rem;
        }
                /* Print Settings */
        @media print {
            @page { 
                margin: 0; 
            }
            body { 
                background: white !important; 
                padding: 0 !important; 
            }
            .challan-container {
                border: none !important;
                box-shadow: none !important;
            }
            .header {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .section-header {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .badge-assessment {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
            .btn {
                display: none !important; 
            }
            .footer-note {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="challan-container">
            <!-- Header -->
            <div class="header">
                <div class="govt-logo">
                    <i class="fas fa-file-signature"></i>
                </div>
                <div class="challan-title">OFFICIAL INSPECTION REPORT</div>
                <p class="mt-2 mb-0 opacity-75">1st Visit - Deficiency Report</p>
            </div>

            <div class="content-wrapper">
                <!-- Building Information -->
                <div class="building-info">
                    <h5><i class="fas fa-building"></i>Building Information</h5>
                    <div class="row">
                        <div class="col-md-6">
                            <p><i class="fas fa-signature"></i><strong>Building Name:</strong> {{ $building->buildingname }}</p>
                            <p><i class="fas fa-location-dot"></i><strong>Address:</strong> {{ $building->buildingaddress }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><i class="fas fa-home"></i><strong>Type:</strong> {{ $building->buildingtype }}</p>
                            <p><i class="fas fa-user"></i><strong>Owner:</strong> {{ $building->focalperson }} ({{ $building->phoneno }})</p>
                        </div>
                    </div>
                </div>

                <!-- Deficiencies Section -->
                <div class="section-header">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    Deficiencies to Rectify
                </div>

                <!-- Factors Table -->
                <div class="table-container">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th style="width: 60px;">#</th>
                                    <th>Accessibility Factor</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($nonCompliantFactors as $index => $factor)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td><strong>{{ $factor->factor }}</strong></td>
                                        <td>
                                            <span class="badge-assessment bg-danger">
                                                {{ $factor->assessment }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="3" class="text-center text-success py-4 fw-bold">
                                            <i class="fas fa-check-circle me-2"></i> No deficiencies found. Building is compliant.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Contact / Note -->
                <div class="footer-note">
                    <p class="mb-1"><strong>Note:</strong> Please rectify the above deficiencies to avoid fines on re-inspection.</p>
                    <p class="mb-0">Generated by Building Control Authority | {{ date('F j, Y') }}</p>
                </div>

                <div class="text-center mt-4">
                    <button onclick="window.print()" class="btn btn-primary px-4"><i class="fas fa-print me-2"></i>Print Report</button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>