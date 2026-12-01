<!DOCTYPE html>
<html lang="en" class="notranslate" translate="no">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="google" content="notranslate">
    <meta name="googlebot" content="notranslate">
    <title>Concession Details</title>
    <!-- Bootstrap CSS -->
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        .goog-te-banner-frame, .skiptranslate, #goog-gt-, .goog-te-balloon-frame { display: none !important; }
        body {
            top: 0px !important;
        }
        .card-container {
            display: flex;
            justify-content: center;
            align-items: top;
            margin-top: 50px;
            min-height: fit-content;
        }
        .card {
            width: 100%;
            max-width: 1200px;
        }
    </style>
</head>
<body class="notranslate">
    <div class="container card-container">
        <div class="row">
            <div class="col-md-12">

                <div class="alert alert-warning p-3 mb-3 shadow-sm" style="border-left: 6px solid #f59e0b; background-color: #fffbeb; border-radius: 8px;">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h5 class="mb-0 text-dark font-weight-bold" style="font-size: 1.15rem;">
                            <i class="fas fa-exclamation-triangle text-warning mr-1"></i> Notice
                        </h5>
                        <h5 class="mb-0 font-weight-bold" style="font-size: 1.2rem; color: #b45309; direction: rtl;">
                            اہم اطلاع
                        </h5>
                    </div>
                    @php
                        $reasonText = $concessionReason ?? 'You are already taking fund from one of these departments. Unfortunately, you cannot avail facility of Himmat Card. / آپ پہلے سے کسی سرکاری محکمے سے فنڈ لے رہے ہیں اس لیے ہمت کارڈ کے اہل نہیں ہیں۔';
                        $reasonParts = preg_split('/\s*\/\s*(?=[\x{0600}-\x{06FF}])/u', $reasonText, 2);
                    @endphp
                    <div class="mt-2">
                        <div class="text-dark font-weight-bold" style="font-size: 1.05rem; line-height: 1.6;">
                            {{ $reasonParts[0] }}
                        </div>
                        @if(isset($reasonParts[1]) && !empty(trim($reasonParts[1])))
                            <div class="mt-2 pt-2 font-weight-bold" style="font-size: 1.15rem; color: #92400e; line-height: 1.9; direction: rtl; text-align: right; border-top: 1px dashed rgba(245, 158, 11, 0.45);">
                                {{ $reasonParts[1] }}
                            </div>
                        @endif
                    </div>
                </div>

                <div class="mt-3 text-right">
                    <a href="{{ url('/himmatcard-verification') }}" class="btn btn-primary btn-sm">Back to Verification</a>
                </div>

            </div>
        </div>
    </div>

    <!-- Bootstrap JS, Popper.js, and jQuery -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
