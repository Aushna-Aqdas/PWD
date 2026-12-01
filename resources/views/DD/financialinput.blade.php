@extends('frontside.layouts.app')
@section('content')
<style>

    body{
        overflow-x: hidden;
    }
    </style>

<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <title>Bait-ul-Maal</title>
</head>


<body>


    <div class="container" style="margin-left:20%; margin-top:3%">
        <div class="row justify-content-center" Style="">
            <div class="col-md-10">
                <div class="card">
                    <div class="card-header" style="text-align:center;  background-color:#0e3e66; color:white;font-size:200%;" padding="top-bottom:10%">{{ __('Fund Allocation') }}</div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('recovery.update') }}" enctype="multipart/form-data">
                            @csrf

                            <div class="row mb-3">

                                <div class="container">

                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-md-6">
                                        <label for="html" style="margin-left:10px;"><b>Select District</b></label>
                                        </div>

                             <div class="col-md-6">
                                <select  class="" id="district" name="district" style="border-radius:10px; padding:5px; margin-bottom: 8px; width:192px;">
                                    <option value="">Select District </option>

                                        @foreach ($districtName as $dist)

                                            <option value="{{ $dist->id }}">
                                                {{ $dist->dname }}
                                            </option>
                                        @endforeach
                                    </select>

                                </div>
                                        </div>

                                    <div class="row">
                                        <div class="col-md-6">

                                    <label for="html" style="margin-left:10px;"><b>Select Year</b></label>
                                    </div>
                                    <div class="col-md-6">

                                    <select  class="" id="year" name="year" style="border-radius:10px; padding:5px; margin-bottom: 8px; width:192px;">
                                        <option value="">Select Year</option>
                                        <option value="2022">2022</option>
                                        <option value="2023">2023</option>
                                        <option value="2024">2024</option>
                                        <option value="2025">2025</option>
                                        <option value="2026">2026</option>

                                        </select>

                                    </div>
                                    </div>

                                <div class="row">
                                        <div class="col-md-6">

                                    <label for="html" style="margin-left:10px;"><b>Select Month</b></label>
                                    </div>
                                    <div class="col-md-6">

                                    <select  class="" id="month" name="month" style="border-radius:10px; padding:5px; margin-bottom: 8px; width:192px;">
                                        <option value="">Select Month</option>
                                        <option value="January">January</option>
                                        <option value="February">February</option>
                                        <option value="March">March</option>
                                        <option value="April">April</option>
                                        <option value="May">May</option>
                                        <option value="June">June</option>
                                        <option value="July">July</option>
                                        <option value="August">August</option>
                                        <option value="September">September</option>
                                        <option value="October">October</option>
                                        <option value="November">November</option>
                                        <option value="December">December</option>
                                        </select>

                                    </div>
                                    </div>
                                    <div class="row" style="margin-left:10px;">
                                            <input type="checkbox" id="showCheckbox" style="">
                                            <label for="" style="margin-left:10px;">Admin Expenses</label>
                                    </div>
                                    <div class="row" id="admin" style="display: none;">
                                        <div class="col-md-6">

                                    <label for="html" style="margin-left:10px;"><b>Admin Expenses</b></label>
                                    </div>
                                    <div class="col-md-6">
                                        <input step=any style="border-radius:10px;padding: 5px; margin-bottom: 8px;" id="adminexpenses" type="number" class="" name="adminexpenses" value=""  autofocus placeholder="Admin Expense">
                                    </div>
                                    </div>
                                
                                        <div class="row" id="upload" style="display: none;">
                                        <div class="col-md-6">
    
                                    <label for="html"><b>Upload Monthly Expense PDF</b></label>
                                    </div>
    
                                    <div class="col-md-6">
                                        <input type="file" style="border-radius:10px; padding:5px; margin-bottom:8px;" id="monthlyexpense" name="monthlyexpense" accept=".png,.jpg,.jpeg,.pdf" onchange="validateFile(event, 'monthlyexpense')">
                                    </div>
                                    </div>
                                    <div class="row" style="margin-left:10px;">
                                        <input type="checkbox" id="donationCheckbox" style="">
                                        <label for="" style="margin-left:10px;">Bank Profit/Donation</label>
                                </div>
                                    <div class="row" id="bank" style="display: none;">
                                        <div class="col-md-6">
                                            
    
                                    <label for="html" style="margin-left:15px;"><b>Bank Profit/Donation</b></label>
                                    </div>
    
                                    <div class="col-md-6">
                                        <input step=any style="border-radius:10px;padding: 5px; margin-bottom: 8px;" id="bankdonation" type="number" class="" name="bankdonation" value=""  autofocus placeholder="Bank Profit/Donation">
                                    </div>
                                    </div>
                                <div class="col-md-12">
                                    <div class="row" id="recovery" style="display: none;">
                                    <div class="col-md-6">

                                <label for="html"><b>Recovery Loan</b></label>
                                </div>

                                <div class="col-md-6">
                                    <input step=any style="border-radius:10px;padding: 5px; margin-bottom: 8px;" id="recoveryloan" type="number" class="" name="recoveryloan" value=""  autofocus placeholder="Recovery Loan">
                                </div>
                                </div>
                                </div>

                            
                               
                            

                                 <div class="col-md-12">
                                    <div class="row" id="reciept" style="display: none;">
                                    <div class="col-md-6">

                                <label for="html"><b>Bank Statement Reflecting Profits</b></label>
                                </div>

                                <div class="col-md-6">
                                    <input type="file" style="border-radius:10px; padding:5px; margin-bottom:8px" id="bankstatement" name="bankstatement" accept=".png,.jpg,.jpeg,.pdf" onchange="validateFile(event, 'bankstatement')">
                                </div>
                                </div>
                                </div>
                                <div class="col-md-12">
                                    <div class="row" id="profit" style="display: none;">
                                    <div class="col-md-6">

                                <label for="html"><b>Bank Profit Ledger duly signed/verified by Secretary DBMC</b></label>
                                </div>

                                <div class="col-md-6">
                                    <input type="file" style="border-radius:10px; padding:5px; margin-bottom:8px" id="profitledger" name="profitledger" accept=".png,.jpg,.jpeg,.pdf" onchange="validateFile(event, 'profitledger')">
                                </div>
                                </div>
                                </div>

                                


                            <div class="row mb-3">

                            <div class="col-md-8 offset-md-9">
                                    <button type="submit" class="btn btn-primary col-md-3" style="text-align: center;color:white;font-size:100%; margin-top:20px;" >
                                        {{ __('Submit') }}
                                    </button>
                                    </div>

                                </div>

                            </div>

                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
<script>
    // Get references to the checkbox and paragraph elements
const showCheckbox = document.getElementById("showCheckbox");
const donationCheckbox = document.getElementById("donationCheckbox");
const input1= document.getElementById("upload");
const input2 = document.getElementById("admin");
const input3 = document.getElementById("bank");
const input4 = document.getElementById("recovery");
const input5 = document.getElementById("reciept");
const input6 = document.getElementById("profit");






// Attach a change event listener to the checkbox
showCheckbox.addEventListener("change", function() {
    // If the checkbox is checked, display the paragraph; otherwise, hide it
    if (showCheckbox.checked) {
        input1.style.display = "flex";
        input2.style.display = "flex";

    } else {
        input1.style.display = "none";
        input2.style.display = "none";

    }
});
donationCheckbox.addEventListener("change", function() {
    // If the checkbox is checked, display the paragraph; otherwise, hide it
    if (donationCheckbox.checked) {
        input3.style.display = "flex";
        input4.style.display = "flex";
        input5.style.display = "flex";
        input6.style.display = "flex";



    } else {
        input3.style.display = "none";
        input4.style.display = "none";
        input5.style.display = "none";
        input6.style.display = "none";
    }
});

</script>

 <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>

</body>


@endsection
