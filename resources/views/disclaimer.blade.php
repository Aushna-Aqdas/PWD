@extends('layouts.app')

@section('content')

    @include('partials..public-header') 

<style>
    /* Remove horizontal and vertical scrolling */
    html, body {
        height: 100%;
        width: 100%;
        margin: 0;
        padding: 0;
        overflow: hidden; /* No scrolling */
        background-color: #f0f2f5; /* Light background */ /* Optional: Light gray background */
    }

    .container {
       width: 100%;
       max-width: 2200px; /* Increase width from both sides */
       height: auto; /* Auto height */
       display: flex;
       justify-content: center; /* Center align */
       align-items: center;
       padding-left: 200px; 
       padding-right: 200px; 
    }

    .card {
        max-width: 2200px; /* Increase width */
        width: 1000%; /* Responsive */
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
    }
    .text-center h2{
        display: block; /* Ensure h2 is on a separate line */
       font-weight: 900; /* Maximum Boldness */
       color: black; /* Darker Black */
       text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3); /* Shadow Effect */
       /* display: inline-block; Fit highlight to text */
       padding: 5px 10px; /* Extra spacing around text */
       border-radius: 5px; /* Rounded corners */
    }
    .text-center h3 {
        display: block; /* Ensure h2 is on a separate line */
       font-weight: 900; /* Maximum Boldness */
       color: black; /* Darker Black */
       text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3); /* Shadow Effect */
       /* display: inline-block; Fit highlight to text */
       padding: 5px 10px; /* Extra spacing around text */
       border-radius: 5px; /* Rounded corners */
    }
    .col-md-6 h4 {
        /* display: block; Ensure h2 is on a separate line */
       font-weight: 900; /* Maximum Boldness */
       color: black; /* Darker Black */
       text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3); /* Shadow Effect */
       display: inline-block; /* Fit highlight to text */
       padding: 5px 10px; /* Extra spacing around text */
       border-radius: 5px; /* Rounded corners */
    }
    .text-center p {
       font-weight: 600; /* Maximum Boldness */
       color: black; /* Darker Black */
       text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.3); /* Light Shadow for Depth */
    }


</style>

<div class="container">
    <div class="card shadow-lg p-4">
        <div class="card-body">
            {{-- Heading --}}
            <div class="text-center mb-4">
                <h2 class="fw-bold text-dark text-uppercase" style="font-size: 26px;">SOCIAL WELFARE & BAIT-UL-MAAL DEPARTMENT</h2>
                <h3 class="fw-bold text-dark text-uppercase" style="font-size: 22px;">PUBLIC NOTICE | <span dir="rtl">پبلک نوٹس</span></h3>
            </div>

            <div class="row">
                {{-- English Section --}}
                <div class="col-md-6 border-end">
                    <h4 class="fw-bold text-dark text-uppercase" style="font-size: 20px;">NOTICE</h4>
                    <p class="mt-3 text-justify fw-bold" style="font-size: 18px; line-height: 1.6;">
                        "Social Welfare & Bait-ul-Maal Department holds the authority to permanently block and de-credit 
                        Himmat Card accounts of beneficiaries, whose information is incorrect e.g. wrong/expired CNIC, 
                        deceased beneficiary, deceased guardian, or any beneficiary with prolonged delay in receiving the Himmat Card."
                    </p>
                </div>

                {{-- Urdu Section --}}
                <div class="col-md-6 text-right" dir="rtl" style="font-family: 'Noto Nastaliq Urdu', serif;">
                    <h4 class="fw-bold text-dark text-uppercase" style="font-size: 20px;">انتباہ!</h4>
                    <p class="mt-3 text-justify fw-bold" style="font-size: 18px; line-height: 1.6;">
                        سوشل ویلفیئر اینڈ بیت المال ڈیپارٹمنٹ کو یہ اختیار حاصل ہے کہ وہ ایسے مستفید افراد، جن کی معلومات غلط ہوں جیسے غلط / 
                        ایکسپائر شدہ شناختی کارڈ، فوت شدہ مستفید یا فوت شدہ سرپرست، یا جنہوں نے لمبے عرصے تک اپنا ہمّت کارڈ وصول نہ کیا ہو، 
                        کے اکاؤنٹس کو مستقل طور پر بلاک اور ڈی کریڈٹ کر سکتا ہے۔
                    </p>
                </div>
            </div>

            {{-- Footer --}}
            <div class="text-center mt-4 border-top pt-3">
                <p class="fw-bold mb-0" style="font-size: 18px;">For More Information, Contact:</p>
                <p class="mb-0 fw-bold" style="font-size: 18px;">Social Welfare & Bait-ul-Maal Department</p>
                <p class="fw-bold" style="font-size: 16px;">Email: support@swbm.gov.pk | Helpline: 0800-12345</p>
            </div>
        </div>
    </div>
</div>
@endsection
