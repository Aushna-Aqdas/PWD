<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Challan Form</title>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        background: #f4f6fb;
        font-family: 'Segoe UI', Tahoma, sans-serif;
        padding: 20px;
        color: #333;
    }
    .challan-wrapper {
        background: white;
        border-radius: 8px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        max-width: 700px;
        margin: auto;
        border: 1px solid #e5e7eb;
    }
    .challan-header {
        background: #1e293b;
        color: white;
        padding: 1rem;
        text-align: center;
        border-radius: 8px 8px 0 0;
    }
    .challan-header h2 {
        margin: 0;
        font-size: 1.5rem;
        letter-spacing: 1px;
    }
    .form-label {
        font-weight: 500;
        margin-bottom: 0.25rem;
    }
    .form-control, textarea {
        background: #f9fafb;
        border: 1px solid #d1d5db;
        padding: 0.65rem;
        border-radius: 6px;
        font-size: 0.95rem;
    }
    .form-control[readonly], textarea[readonly] {
        background: #f3f4f6;
        cursor: not-allowed;
    }
    .challan-body {
        padding: 1.5rem;
    }
    .challan-footer {
        text-align: center;
        padding: 0.75rem;
        font-size: 0.85rem;
        color: #6b7280;
        border-top: 1px solid #e5e7eb;
        background: #f9fafb;
        border-radius: 0 0 8px 8px;
    }

    /* Print Styles */
    @media print {
        body {
            background: white;
        }
        .challan-wrapper {
            box-shadow: none;
            border: 1px solid black;
            max-width: 100%;
        }
        .challan-header {
            background: none;
            color: black;
            border-bottom: 1px solid black;
        }
        .form-control, textarea {
            border: 1px solid black;
            background: white !important;
            -webkit-print-color-adjust: exact;
        }
        .challan-footer {
            background: none;
            border-top: 1px solid black;
            color: black;
        }
    }
</style>
</head>
<body>

<div class="challan-wrapper">
    <!-- Header -->
    <div class="challan-header">
        <h2>Challan</h2>
    </div>

    <!-- Body -->
    <div class="challan-body">
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Building Name</label>
                <input type="text" class="form-control" value="Main Office Plaza" readonly>
            </div>
            <div class="col-md-6">
                <label class="form-label">Payable Amount</label>
                <input type="text" class="form-control" value="2,500.50" readonly>
            </div>
            <div class="col-md-12">
                <label class="form-label">Remarks</label>
                <textarea class="form-control" rows="3" readonly>Payment for building maintenance - January 2025</textarea>
            </div>
        </div>
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Old Image</label>
            </div>
            <div class="col-md-6">
                <label class="form-label">Updated Image</label>
            </div>

        </div>
    </div>

    <!-- Footer -->
    <div class="challan-footer">
    </div>
</div>

</body>
</html>
