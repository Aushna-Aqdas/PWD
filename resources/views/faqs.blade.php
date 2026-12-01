@extends('layouts.app')

@section('content')

@include('partials.public-header'){{-- Naya header include kar diya --}}

    <div class="faq-container">
        <h1>Frequently Asked Questions (FAQs) - Himmat Card</h1>
        <div class="faq-box">
            <ul>
                <li><strong class="faq-question">What is Himmat Card?</strong>
                    <p class="faq-answer">Himmat Card is a government initiative providing  quarterly stipend of Rs. 10,500.</p>
                </li>

                <li><strong class="faq-question">What is the main objective of the Himmat Card project?</strong>
                    <p class="faq-answer">The project aims to provide financial assistance to PWDs assessed as 'Not Fit to Work' to support their socio-economic empowerment.</p>
                </li>
                <li><strong class="faq-question">Who is responsible for issuing the Himmat Card?</strong>
                    <p class="faq-answer">The Himmat Card is issued by the Government of Punjab through the Social Welfare Department.</p>
                </li>
                <li><strong class="faq-question">Is the Himmat Card available all over Pakistan?</strong>
                    <p class="faq-answer">No, currently, the Himmat Card is only available for eligible Persons with Disabilities (PWDs) residing in Punjab. Only those individuals whose CNIC is registered in Punjab are eligible to continue receiving benefits under this program. The initiative is managed by the Punjab government, and at present, it is not available in other provinces of Pakistan.
                <li><strong class="faq-question">How much financial assistance does a person get through the Himmat Card?</strong>
                    <p class="faq-answer">Each eligible beneficiary receives Rs. 10,500 per quarter.</p>
                </li>
                <li><strong class="faq-question">Who is eligible for Himmat Card?</strong>
                    <p class="faq-answer">A person is eligible if they meet the following criteria:
                        <br>- Certified as a PWD by Social Welfare Punjab
                        <br>- Assessed as ‘Not Fit to Work’
                        <br>- Not employed in any government or private office
                        <br>- Not receiving financial assistance from BISP, PSPA, Zakat, etc.
                        <br>- PMT score does not exceed 45</p>
                </li>
                <li><strong class="faq-question">What documents are required for eligibility for the Himmat Card?</strong>
                    <p class="faq-answer">To be eligible, the applicant must provide::
                        <br>- •	Valid CNIC/B-Form issued by NADRA
                        <br>- •	Disability certificate from the Social Welfare Department
                        <br>- •	Updated contact details and residential address
                </li>
                <li><strong class="faq-question">What if my PMT score is more than 45?</strong>
                    <p class="faq-answer">If your PMT score exceeds 45, you are not eligible for the Himmat Card.</p>
                </li>
                <li><strong class="faq-question">What if I am receiving funds from BISP, PSPA, or Zakat?</strong>
                    <p class="faq-answer">You are not eligible for Himmat Card if you are receiving financial aid from these programs.</p>
                </li>
                <li><strong class="faq-question">What if I am ‘Fit to Work’?</strong>
                    <p class="faq-answer">The Himmat Card is only for individuals assessed as ‘Not Fit to Work.’</p>
                </li>
                <li><strong class="faq-question">Is a child with a disability eligible for the Himmat Card?</strong>
                    <p class="faq-answer">Yes, if the child is certified as a Person with Disability (PWD) and meets the eligibility criteria, their parent or guardian will be considered on their behalf.</p>
                </li>
                <li><strong class="faq-question">Is there any age limit for eligibility for the Himmat Card?</strong>
                    <p class="faq-answer">There is no specific age limit, but applicants must meet the eligibility criteria.</p>
                </li>
                <li><strong class="faq-question">How can I check the status of my application?</strong>
                    <p class="faq-answer">You can check your application status online through the https://dpmis.punjab.gov.pk/himmatcard-verification or by contacting the Social Welfare Office.</p>
                </li>
                <li><strong class="faq-question">What if my CNIC is shortlisted but my data is not updated?</strong>
                    <p class="faq-answer">You must update your data through the DPMIS portal or visit the Social Welfare Office.</p>
                </li>
                <li><strong class="faq-question">What if I lose my Himmat Card?</strong>
                    <p class="faq-answer">You should report the lost card to the Social Welfare Department and request a replacement.</p>
                </li>
                <li><strong class="faq-question">If I registered after June 2nd, will I receive the card?</strong>
                    <p class="faq-answer">Yes, if eligible, your case will be processed in the second batch..</p>
                </li>
                <li><strong class="faq-question">Can I update my information after being automatically shortlisted for the Himmat Card</strong>
                    <p class="faq-answer">Yes, you can update your details through the DPMIS portal or by visiting the Social Welfare Office.</p>
                </li>
                <li><strong class="faq-question">How are Himmat Cards distributed?</strong>
                    <p class="faq-answer">The cards are issued in two batches: 
                        <br>-First batch (40,000 beneficiaries) 
                        <br>- Second batch (25,000 beneficiaries).</p>
                </li>
                <li><strong class="faq-question">What if I did not receive the stipend after being approved?</strong>
                    <p class="faq-answer">If you are eligible but did not receive the stipend, check your bank account details or contact the Social Welfare Department for assistance.</p>
                </li>
                <li><strong class="faq-question">What if my fingerprint does not match in biometric verification?</strong>
                    <p class="faq-answer">You should update your fingerprint data through camp officers or service providers and try again.</p>
                </li>
                <li><strong class="faq-question">What if my CNIC is expired?</strong>
                    <p class="faq-answer">Your CNIC must be renewed, as an expired CNIC is not accepted for the Himmat Card.</p>
                </li>
                <li><strong class="faq-question">Can I visit an office for queries?</strong>
                    <p class="faq-answer">Office locations are shared only with PWDs who need to update data or attend a disability board assessment.</p>
                </li>
                <li><strong class="faq-question">How can I contact support for Himmat Card issues?</strong>
                    <p class="faq-answer"> you can call the helpline num 1312 or visit your social welfare and bait-ul-maal dist/tehsil campoffice for help</p>
                </li>
                <li><strong class="faq-question">I was verified for the Himmat Card, but I still haven’t received it. Why?</strong>
                    <p class="faq-answer"> As per the Government of Punjab initiative, the first 65,000 beneficiaries with clean and clear data who meet the specified criteria are shortlisted to receive the Himmat Card on a first-come, first-served basis. If you are not among the first 65,000, you may be considered in future batches if the government decides to add more beneficiaries.</p>
                </li>
                <li><strong class="faq-question">Can I file a complaint if I have not received my Himmat Card?</strong>
                    <p class="faq-answer"> No, there is no need to file a complaint if you have not received your Himmat Card, as it is issued through an automated system based on specific eligibility criteria.</p>
                </li>
                <li><strong class="faq-question">I have received my Himmat Card, but my payment has not been transferred. What should I do?</strong>
                    <p class="faq-answer">If you have received your Himmat Card but have not yet received your payment, please wait for the designated time period, which is quarterly (3 months). An SMS will be sent to you with the payment details. If you face any issues, please visit your nearest district camp office or contact the helpline 1312 for assistance.</p>
                </li>
                <li><strong class="faq-question">Will the Himmat Card be renewed every year?</strong>
                    <p class="faq-answer">Currently, the program is approved until June 2025. The government may decide to extend it based on performance and funding.</p>
                </li>
            </ul>
        </div>
    </div>

    <style>
        .faq-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background-color: #f8f9fa;
        }

        .faq-box {
            width: 60%;
            background: white;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 10px;
            box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.1);
        }

        .faq-answer {
            display: none;
            margin-top: 5px;
            font-size: 14px;
            padding: 10px;
            background: #eef2ff;
            border-radius: 5px;
        }

        .faq-question {
            cursor: pointer;
            color: #007bff;
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }

        .faq-question:hover {
            text-decoration: underline;
        }
    </style>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function(){
            $(".faq-question").click(function(){
                $(this).next(".faq-answer").slideToggle();
            });
        });
    </script>
@endsection
