<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Payment - {{ $building->buildingname }}</title>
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
            --success-color: #2e7d32;
            --danger-color: #c62828;
            --warning-color: #f57c00;
            --info-color: #0288d1;
            --bg-gradient: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 50%, #a5d6a7 100%);
            --card-shadow: 0 8px 32px rgba(26, 95, 35, 0.12);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: var(--bg-gradient);
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            padding: 2rem 0;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background:
                radial-gradient(circle at 10% 20%, rgba(255, 255, 255, 0.3) 0%, transparent 40%),
                radial-gradient(circle at 90% 80%, rgba(255, 255, 255, 0.2) 0%, transparent 40%);
            pointer-events: none;
            z-index: 0;
        }

        .container {
            position: relative;
            z-index: 1;
        }

        .payment-container {
            background: white;
            border-radius: 16px;
            box-shadow: var(--card-shadow);
            padding: 0;
            margin: 0 auto;
            max-width: 800px;
            overflow: hidden;
            animation: fadeInUp 0.6s ease-out;
            border: 3px solid var(--govt-primary);
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .payment-header {
            background: linear-gradient(135deg, var(--govt-primary) 0%, var(--govt-secondary) 100%);
            color: white;
            padding: 2.5rem 2rem;
            position: relative;
            overflow: hidden;
            border-bottom: 4px solid #ffd700;
        }

        .payment-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -10%;
            width: 300px;
            height: 300px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            border-radius: 50%;
        }

        .payment-body {
            padding: 2.5rem;
        }

        .building-info-card {
            background: linear-gradient(135deg, var(--govt-light) 0%, #c8e6c9 100%);
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            border-left: 5px solid var(--govt-primary);
            box-shadow: 0 4px 15px rgba(26, 95, 35, 0.08);
        }

        .amount-display {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--govt-secondary);
            text-align: center;
            margin: 1rem 0;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.1);
        }

        .payment-method-card {
            border: 2px solid #dee2e6;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            background: white;
        }

        .payment-method-card:hover,
        .payment-method-card.selected {
            border-color: var(--govt-accent);
            background-color: #f8fff9;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(76, 175, 80, 0.15);
        }

        .payment-method-card.selected {
            border-width: 3px;
            border-color: var(--govt-secondary);
        }

        .submit-btn {
            background: linear-gradient(135deg, var(--govt-accent) 0%, var(--govt-secondary) 100%);
            border: none;
            padding: 1rem 2rem;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3);
            color: white;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(76, 175, 80, 0.4);
            background: linear-gradient(135deg, var(--govt-secondary) 0%, var(--govt-accent) 100%);
            color: white;
        }

        .submit-btn:disabled {
            background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
            transform: none;
            box-shadow: none;
            cursor: not-allowed;
        }

        .back-btn {
            background: linear-gradient(135deg, #6c757d 0%, #5a6268 100%);
            border: none;
            padding: 1rem 2rem;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.3s ease;
            color: white;
        }

        .back-btn:hover {
            transform: translateY(-2px);
            background: linear-gradient(135deg, #5a6268 0%, #6c757d 100%);
            color: white;
        }

        .security-badge {
            background: linear-gradient(135deg, var(--govt-light) 0%, #c8e6c9 100%);
            border: 2px solid var(--govt-accent);
            border-radius: 8px;
            padding: 1rem;
            text-align: center;
            margin-top: 1rem;
        }

        .timeout-alert {
            background: linear-gradient(135deg, #fff3e0 0%, #ffe0b2 100%);
            border: 2px solid var(--warning-color);
            border-radius: 8px;
            padding: 1rem;
            text-align: center;
            margin-bottom: 1rem;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.02); }
            100% { transform: scale(1); }
        }

        .timeout-danger {
            background: linear-gradient(135deg, #ffebee 0%, #ffcdd2 100%);
            border: 2px solid var(--danger-color);
            animation: shake 0.5s;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        .form-control:focus {
            border-color: var(--govt-accent);
            box-shadow: 0 0 0 0.25rem rgba(76, 175, 80, 0.25);
        }

        .form-check-input:checked {
            background-color: var(--govt-accent);
            border-color: var(--govt-accent);
        }

        .form-check-input:focus {
            border-color: var(--govt-accent);
            box-shadow: 0 0 0 0.25rem rgba(76, 175, 80, 0.25);
        }

        .text-primary {
            color: var(--govt-primary) !important;
        }

        .text-success {
            color: var(--success-color) !important;
        }

        .text-warning {
            color: var(--warning-color) !important;
        }

        .text-danger {
            color: var(--danger-color) !important;
        }

        .text-info {
            color: var(--info-color) !important;
        }

        .alert-success {
            background: linear-gradient(135deg, #e8f5e9 0%, #c8e6c9 100%);
            border-color: var(--govt-accent);
            color: var(--govt-dark);
        }

        .alert-danger {
            background: linear-gradient(135deg, #ffebee 0%, #ffcdd2 100%);
            border-color: var(--danger-color);
            color: var(--danger-color);
        }

        @media (max-width: 768px) {
            .payment-body {
                padding: 2rem 1.5rem;
            }

            .payment-header {
                padding: 2rem 1.5rem;
            }

            .amount-display {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="payment-container">
            <div class="payment-header">
                <div class="text-center">
                    <h1><i class="fas fa-credit-card me-2"></i>Secure Payment Portal</h1>
                    <p class="mb-0 mt-2">Government Building Compliance System</p>
                </div>
            </div>

            <div class="payment-body">
                <!-- Building Information -->
                <div class="building-info-card">
                    <h5 class="mb-3" style="color: var(--govt-primary);">
                        <i class="fas fa-building me-2"></i>Building Information
                    </h5>
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-2"><strong>Building Name:</strong> {{ $building->buildingname }}</p>
                            <p class="mb-2"><strong>Address:</strong> {{ $building->buildingaddress }}</p>
                        </div>
                        <div class="col-md-6">
                            <p class="mb-2"><strong>Type:</strong> {{ $building->buildingtype }}</p>
                            <p class="mb-0"><strong>Ownership:</strong> {{ $building->buildingownership }}</p>
                        </div>
                    </div>
                </div>

                <!-- Payment Timer Alert -->
                <div class="timeout-alert" id="timeoutAlert">
                    <i class="fas fa-clock me-2"></i>
                    <strong>Time Limit:</strong>
                    <span id="paymentTimer" class="fw-bold">02:00</span> minutes to complete payment
                </div>

                <!-- Payment Form -->
                <form id="paymentForm">
                    @csrf
                    <input type="hidden" name="amount" value="{{ $totalFine }}">

                    <!-- Amount Display -->
                    <div class="text-center mb-4">
                        <h5 class="text-muted mb-2">Total Amount Due</h5>
                        <div class="amount-display">
                            PKR {{ number_format($totalFine, 2) }}
                        </div>
                    </div>

                    <!-- Consumer Number -->
                    <div class="mb-4">
                        <label for="consumer_number" class="form-label fw-bold" style="color: var(--govt-primary);">
                            <i class="fas fa-id-card me-2"></i>Consumer Number *
                        </label>
                        <input type="text" class="form-control form-control-lg"
                               id="consumer_number" name="consumer_number"
                               placeholder="Enter 19-digit consumer number"
                               maxlength="19" required pattern="[0-9]{19}"
                               title="Please enter exactly 19 digits">
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            Your 19-digit unique consumer number as provided in the challan
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="mb-4">
                        <label class="form-label fw-bold" style="color: var(--govt-primary);">
                            <i class="fas fa-credit-card me-2"></i>Select Payment Method *
                        </label>

                        <div class="payment-method-card" data-method="online">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method"
                                       id="online" value="online" required>
                                <label class="form-check-label w-100" for="online">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-credit-card fa-2x text-primary me-3"></i>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1 fw-bold">Credit/Debit Card</h6>
                                            <p class="mb-0 text-muted">Pay securely with your Visa, MasterCard, or UnionPay</p>
                                        </div>
                                        <i class="fas fa-check-circle text-success" style="display: none;"></i>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div class="payment-method-card" data-method="bank">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method"
                                       id="bank" value="bank" required>
                                <label class="form-check-label w-100" for="bank">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-university fa-2x text-success me-3"></i>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1 fw-bold">Bank Transfer</h6>
                                            <p class="mb-0 text-muted">Transfer directly from your bank account</p>
                                        </div>
                                        <i class="fas fa-check-circle text-success" style="display: none;"></i>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div class="payment-method-card" data-method="mobile_banking">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="payment_method"
                                       id="mobile_banking" value="mobile_banking" required>
                                <label class="form-check-label w-100" for="mobile_banking">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-mobile-alt fa-2x text-info me-3"></i>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1 fw-bold">Mobile Banking</h6>
                                            <p class="mb-0 text-muted">Pay using JazzCash, EasyPaisa, or other mobile wallets</p>
                                        </div>
                                        <i class="fas fa-check-circle text-success" style="display: none;"></i>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Terms and Conditions -->
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" id="terms" required>
                        <label class="form-check-label" for="terms">
                            I agree to the <a href="#" class="text-decoration-none" style="color: var(--govt-primary);">Terms and Conditions</a>
                            and authorize the payment of <strong>PKR {{ number_format($totalFine, 2) }}</strong>
                        </label>
                    </div>

                    <!-- Security Badge -->
                    <div class="security-badge">
                        <i class="fas fa-shield-alt fa-2x text-primary mb-2"></i>
                        <h6 class="mb-1" style="color: var(--govt-primary);">100% Secure Payment</h6>
                        <p class="mb-0 small" style="color: var(--govt-dark);">Your payment information is encrypted and secure</p>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex gap-3 mt-4">
                        <a href="{{ url()->previous() }}" class="btn back-btn flex-fill">
                            <i class="fas fa-arrow-left me-2"></i>Back to Challan
                        </a>
                        <button type="submit" class="btn submit-btn flex-fill" id="submitBtn">
                            <i class="fas fa-lock me-2"></i>Pay Now Securely
                        </button>
                    </div>
                </form>

                <!-- Payment Success Modal -->
                <div class="modal fade" id="successModal" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-header text-white" style="background: linear-gradient(135deg, var(--govt-primary) 0%, var(--govt-secondary) 100%);">
                                <h5 class="modal-title">
                                    <i class="fas fa-check-circle me-2"></i>Payment Successful
                                </h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body text-center py-4">
                                <i class="fas fa-check-circle fa-4x text-success mb-3"></i>
                                <h4 class="text-success mb-3">Thank You!</h4>
                                <p id="successMessage" class="mb-3"></p>
                                <div id="paymentDetails" class="text-start"></div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn w-100 text-white" style="background: linear-gradient(135deg, var(--govt-accent) 0%, var(--govt-secondary) 100%);"
                                        onclick="window.location.href='{{ route('challan.show', $building->id) }}'">
                                    <i class="fas fa-receipt me-2"></i>View Updated Challan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(document).ready(function() {
            // Payment timeout variables
            let paymentTimer;
            const paymentTimeout = 2 * 60 * 1000; // 2 minutes in milliseconds
            let paymentStartTime = Date.now();
            let paymentExpired = false;

            // Start payment timer
            startPaymentTimer();

            // Payment method selection
            $('.payment-method-card').click(function() {
                if (paymentExpired) return;

                $('.payment-method-card').removeClass('selected');
                $('.payment-method-card .fa-check-circle').hide();
                $(this).addClass('selected');
                $(this).find('input[type="radio"]').prop('checked', true);
                $(this).find('.fa-check-circle').show();
            });

            function startPaymentTimer() {
                const timerElement = $('#paymentTimer');
                const timeoutAlert = $('#timeoutAlert');
                const submitBtn = $('#submitBtn');

                paymentTimer = setInterval(function() {
                    const elapsed = Date.now() - paymentStartTime;
                    const remaining = paymentTimeout - elapsed;

                    if (remaining <= 0) {
                        clearInterval(paymentTimer);
                        paymentExpired = true;
                        submitBtn.prop('disabled', true).html('<i class="fas fa-clock me-2"></i>Payment Time Expired');
                        timerElement.html('TIME EXPIRED!');
                        timeoutAlert.removeClass('timeout-alert').addClass('timeout-danger');
                        timeoutAlert.html('<i class="fas fa-exclamation-triangle me-2"></i><strong>Payment Session Expired:</strong> Please refresh the page and try again.');

                        // Disable form elements
                        $('input, button').not('.back-btn').prop('disabled', true);
                        $('.payment-method-card').css('cursor', 'not-allowed').off('click');

                        // Show timeout message
                        setTimeout(() => {
                            alert('Payment session has expired. Please refresh the page and initiate payment again.');
                        }, 500);
                        return;
                    }

                    const minutes = Math.floor(remaining / 60000);
                    const seconds = Math.floor((remaining % 60000) / 1000);

                    timerElement.html(`${minutes}:${seconds.toString().padStart(2, '0')}`);

                    // Warning when 30 seconds left
                    if (remaining < 30000) {
                        timerElement.addClass('text-danger');
                        if (remaining < 10000) {
                            timeoutAlert.addClass('timeout-danger');
                        }
                    }
                }, 1000);
            }

            // Consumer number validation
            $('#consumer_number').on('input', function() {
                const value = $(this).val();
                if (value.length === 19 && /^\d+$/.test(value)) {
                    $(this).removeClass('is-invalid').addClass('is-valid');
                } else {
                    $(this).removeClass('is-valid').addClass('is-invalid');
                }
            });

            // Form submission
            $('#paymentForm').on('submit', function(e) {
                e.preventDefault();

                if (paymentExpired) {
                    alert('Payment session has expired. Please refresh the page and try again.');
                    return;
                }

                // Validate consumer number
                const consumerNumber = $('#consumer_number').val();
                if (consumerNumber.length !== 19 || !/^\d+$/.test(consumerNumber)) {
                    alert('Please enter a valid 19-digit consumer number.');
                    return;
                }

                const submitBtn = $('#submitBtn');
                const originalText = submitBtn.html();

                submitBtn.html('<i class="fas fa-spinner fa-spin me-2"></i>Processing...');
                submitBtn.prop('disabled', true);

                $.ajax({
                    url: '{{ route("challan.processPayment", $building->id) }}',
                    type: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        if (response.success) {
                            // Stop the timer
                            clearInterval(paymentTimer);

                            $('#successMessage').html(`
                                Your payment has been processed successfully.<br>
                                Complete your payment within 2 minutes using the challan number below.
                            `);
                            $('#paymentDetails').html(`
                                <div class="alert alert-success">
                                    <strong>Payment Details:</strong><br>
                                    <strong>Amount:</strong> PKR ${response.payment.amount_paid}<br>
                                    <strong>Challan No:</strong> ${response.payment.challan_no}<br>
                                    <strong>Consumer No:</strong> ${response.payment.consumer_number}<br>
                                    <strong>Transaction ID:</strong> ${response.payment.transaction_id}<br>
                                    <strong>Payment Date:</strong> ${response.payment.payment_date}<br>
                                    <strong>Payment Time:</strong> ${response.payment.payment_time}<br>
                                    <strong>Complete Before:</strong> ${response.payment.timeout_at}
                                </div>
                                <div class="alert alert-warning">
                                    <i class="fas fa-exclamation-triangle me-2"></i>
                                    <strong>Important:</strong> You have 2 minutes to complete this payment using the challan number above.
                                </div>
                            `);
                            $('#successModal').modal('show');
                        } else {
                            alert('Payment failed: ' + response.message);
                            submitBtn.html(originalText);
                            submitBtn.prop('disabled', false);
                        }
                    },
                    error: function(xhr) {
                        let errorMessage = 'Payment failed. Please try again.';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            errorMessage = xhr.responseJSON.message;
                        } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                            errorMessage = Object.values(xhr.responseJSON.errors).flat().join(', ');
                        }

                        // Show error alert
                        const errorAlert = `
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                <strong>Payment Error:</strong> ${errorMessage}
                                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                            </div>
                        `;
                        $('#paymentForm').prepend(errorAlert);

                        submitBtn.html(originalText);
                        submitBtn.prop('disabled', false);
                    }
                });
            });

            // Refresh page when back button is clicked (if expired)
            $('.back-btn').on('click', function(e) {
                if (paymentExpired) {
                    e.preventDefault();
                    location.reload();
                }
            });
        });
    </script>
</body>
</html>
