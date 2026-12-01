<!DOCTYPE html>
<html lang="en" >
<head>
  <meta charset="UTF-8">
  <meta name="description" content="Collective Marriage Program">
  <meta name="keywords" content="CM, Chief Minister, Punjab, Maryam Nawaz Sharif, Collective Marriages, Mass Wedding, Dhee Rani, Wedding Gift, Program, Social Sector, Help of deserving people, Government Initiative">
  <meta name="author" content="PITB">
  <meta name="robots" content="index, follow">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>Punjab Dhee Rani</title>

  <link rel="icon" href="{{ asset('img/resize-01.png') }}" type="image/png"/>


  <link rel='stylesheet' href='https://maxcdn.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css'>
<link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.0.3/css/font-awesome.css'>

<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
<link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<link rel="stylesheet" href="/stepwise/style.css">


<link rel="stylesheet" href="{{ asset('css/app.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">



</head>

@extends('serviceprovider.dheerani_design.master')
@section('content')


<style>
    .select2-container {
      width: 100%!important;
  }
    span{
      color:red;
    }

    .urdu-text {
      font-family: 'JameelNoori', Arial, sans-serif;
  }


  .fs-title{
      color:#4c0604;
      padding:0 !important;

  }

    /* *{
      overflow-x:hidden;
    } */

      /* Loader styles */
      #loadingDiv {
        position: fixed;
        z-index: 9999; /* Ensure it appears above other elements */
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(255, 255, 255, 0.8); /* Semi-transparent background */
        display: flex;
        justify-content: center;
        align-items: center;
      }

      .loader {
        border-radius: 50%;
        width: 10em;
        height: 10em;
        border: 1.1em solid rgba(0, 0, 0, 0.2);
        border-left: 1.1em solid #000;
        -webkit-animation: load8 1.1s infinite linear;
        animation: load8 1.1s infinite linear;
      }

      @-webkit-keyframes load8 {
        0% {
          -webkit-transform: rotate(0deg);
          transform: rotate(0deg);
        }
        100% {
          -webkit-transform: rotate(360deg);
          transform: rotate(360deg);
        }
      }

      @keyframes load8 {
        0% {
          -webkit-transform: rotate(0deg);
          transform: rotate(0deg);
        }
        100% {
          -webkit-transform: rotate(360deg);
          transform: rotate(360deg);
        }
      }
      @media (max-width: 1024px) {
          .container-fluid{
              margin-left: 0%;
              display: flex;
              justify-content: center;
          }
          .row{
              flex:start;
              margin-left:0%
                          /* border: 2px solid yellowgreen; */
          }
  }
      @media (max-width: 768px) {
          .container-fluid{
              margin-left: 0%;
              /* border: 2px solid greenyellow; */
              display: flex;
              justify-content: center;
          }
          .row{
              flex:start;

              margin-left:0%

              /* border: 2px solid yellowgreen; */
          }
  }

  @media (max-width: 576px) {
      .container-fluid{
              margin-left: 0%;
              display: flex;
              justify-content: center;
               }
  .row{
      margin-left:0%

  }
  }
    </style>

    <body>

        <div id="loadingDiv" style="display:none">
            <div class="loader"></div>
        </div>



        <!-- partial:index.partial.html -->
        <div class="container-fluid">
            <div class="row container-wrap justify-content-center">
                <div class="col-8 text-center p-0 mt-3 mb-2">
                    <div class="card">
                        <h2 id="heading">Punjab Dhee Rani Form <br>
                            <div class="urdu-text">(پنجاب دِھی رانی پروگرام) </div>
                        </h2>

                        <div id="msform">

                            <ul id="progressbar">
                                <li class="active top-cont" id="account"><strong>Bride Info</strong></li>
                                <li id="personal" class="top-cont"><strong>Bride's Parents</strong></li>
                                <li id="payment" class="top-cont"><strong>Groom Info</strong></li>
                                <li id="personal" class="top-cont"><strong>Groom's Parents</strong></li>
                                <li id="personal" class="top-cont"><strong>Attachments</strong></li>
                                <li id="confirm" class="top-cont"><strong>Affidavite</strong></li>
                            </ul>
                            <div class="progress">
                                <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar"
                                    aria-valuemin="0" aria-valuemax="100"></div>
                            </div> <br>
                            <!-- fieldsets -->

                            <fieldset id="step1">

                                <input type="hidden" name="step" id="step" value="1" />

                                {{-- <div class="container text-left">
                            <h4> Instructions: </h4>
                            <p>
                              It is requested that college Librarian submit data by themselves. They do not ask their lower staff to share this vital information.
                            </p>
                          </div> --}}

                                <div class="form-card">
                                    <div class="row">
                                        <div class="col-9">
                                            <p class="fs-title">Bride Information: <span1 class="urdu-text"
                                                    style="font-size: 22px;"> (دلہن کی ذاتی معلومات)</span1>
                                            <p>
                                        </div>
                                        <div class="col-3">
                                            <p class="steps">Step 1 - 6</p>
                                        </div>
                                    </div>

                                    <label class="fieldlabels">Bride Name <span1 class="urdu-text" style="font-size: 22px;">
                                            (دلہن کا نام):</span1>
                                        <span> * <span>
                                    </label>
                                    <input type="text" name="bride_name"
                                        value="" required oninput="validateInput(event)"
                                        placeholder="Enter Bride Name" />

                                    <label class="fieldlabels">Bride CNIC <span1 class="urdu-text" style="font-size: 22px;">
                                            (دلہن کا قومی شناختی کارڈ نمبر):</span1> <span> * <span>
                                    </label>
                                    <input type="number" name="bride_cnic" min="1000000000000" max="9999999999999"  oninput="checkLength(this); validateEvenLastDigit(this);"
                                        value=""
                                        placeholder="Enter Bride CNIC Without Dashes" class="form-control" maxlength="13"
                                        required>


                                    <label class="fieldlabels">Date of Birth <span1 class="urdu-text"
                                            style="font-size: 22px;">(تاریخ پیدائش):</span1>
                                        <span> * <span>
                                    </label>
                                    <input type="date" name="bridedob" id="bridedob" readonly
                                        placeholder="Enter Bride Date of Birth"
                                        value="" class="form-control" required>

                                    <label class="fieldlabels">Age <span1 class="urdu-text" style="font-size: 22px;">(دلہن
                                            کی عمر):</span1>
                                        <span> * <span>
                                    </label>
                                    <input type="number" name="bage" id="bage" readonly class="form-control"
                                        value="" placeholder="Enter Age" required>

                                        <label class="fieldlabels">District <span1 class="urdu-text" style="font-size: 22px;">(ضلع)</span1>
                                            <span> * <span>
                                        </label>

                                        <select id="district" name="district" class="form-control" required style="background-color:#eceff1">
                                            <option value="">Select District</option>
                                            @foreach ($district as $value)
                                            <option value="{{ $value->id }}">{{ $value->name }}</option>
                                            @endforeach
                                          </select>


                                        <label class="fieldlabels">Tehsil <span1 class="urdu-text" style="font-size: 22px;">(تحصیل):</span1>
                                            <span> * <span>
                                        </label>

                                        <select class="form-control" id="tehsil" name="tehsil" required="required" style="background-color:#eceff1"></select>

                                        <label class="fieldlabels">E-Mail Address (Optional)<span1 class="urdu-text" style="font-size: 22px;">(ای میل ):</span1>
                                        </label>

                                        <input type="text" name="email" placeholder="Enter Email Address" value=""/>

                                        <label class="fieldlabels">Contact No# <span1 class="urdu-text" style="font-size: 22px;">( فون نمبر):</span1>
                                            <span> * <span>
                                          </label>
                                          <input type="tel" name="phoneno" id="contact" pattern="[0-9]{11}"  maxlength="11" placeholder="Enter Phone Number" class="form-control" required>




                                    <label class="fieldlabels">Qualification <span1 class="urdu-text"
                                            style="font-size: 22px;">(تعلیم):</span1>
                                    </label>
                                    <select id="dropdown" name="bqualification" class="form-control" style="background-color:#eceff1">


                                        <option disabled selected
                                        style="text-align: left;"> Select One Option (واحد
                                        آپشن منتخب کریں)
                                    </option>

                                    @foreach ($qualification as $qual)
                                    <option value="{{ $qual->id }}">{{ $qual->name }}</option>
                                @endforeach

                                </select>


                                    <label class="fieldlabels">Place of Birth <span1 class="urdu-text"
                                            style="font-size: 22px;">(پیدائش کی جگہ):</span1>
                                        <span> * <span>
                                    </label>

                                    <input type="text" name="place" placeholder="Enter Place Name" oninput="validateInput(event)"
                                        value="" required />

                                    <label class="fieldlabels">Religion <span1 class="urdu-text" style="font-size: 22px;">
                                            (مذہب):</span1>
                                        <span> * <span>
                                    </label>

                            <select id="dropdown" name="religion" class="form-control" required style="background-color:#eceff1" required>
                                <option disabled selected value="">Select Religion</option>
                                <option value="Muslim">Muslim</option>
                                <option value="Hindu">Hindu</option>
                                <option value="Christian">Christian</option>
                                <option value="Sikh">Sikh</option>
                                <option value="Other">Other</option>


                            </select>

                                    <label class="fieldlabels">Nationality <span1 class="urdu-text"
                                            style="font-size: 22px;">(قومیت):</span1>
                                        <span> * <span>
                                    </label>

                            <select id="dropdown" name="nationality" class="form-control" required style="background-color:#eceff1" required>
                                <option disable value="">Select Nationality</option>
                                <option value="Pakistani">Pakistani</option>
                                <option value="Other">Other</option>
                            </select>


                             <label class="fieldlabels">Select One Option <span1 class="urdu-text" style="font-size: 22px;">(اس میں سے ایک آپشن منتخب کریں):</span1>
                                <span> * <span>
                              </label>
                              <select id="dropdown" name="selectone" class="form-control" required style="background-color:#eceff1" required>
                                  <option disabled selected value="">Select One</option>
                                  <option value="Orphan">Orphan<span1 class="urdu-text" style="font-size: 22px;"> یتیم </span1> </option>
                                  <option value="PWD">PWD <span1 class="urdu-text" style="font-size: 22px;">معذور </span1> </option>
                                  <option value="Destitute">Destitute <span1 class="urdu-text" style="font-size: 22px;">بے سہارا </span1> </option>

                                    </select>

                                    {{-- <label class="fieldlabels">Current Marital Status (ازدواجی حیثیت):
                                    <span> * <span>
                                  </label>
                                  <select id="dropdown" name="marital_status" class="form-control" required style="background-color:#eceff1">
                                      <option disabled selected value>Select One</option>
                                      <option value="Unmarried">Unmarried</option>
                                      <option value="Widow">Widow</option>
                                      <option value="Divorced">Divorced</option>
                                    </select> --}}



                                </div> <input type="button" name="next" class="next action-button"
                                    value="Save & Next" />

                            </fieldset>


                            <fieldset id="step2">
                                <input type="hidden" name="useridcheck" id="useridcheck" value="" />


                                <div class="form-card">
                                    <div class="row">
                                        <div class="col-9">
                                            <h2 class="fs-title">Bride's Parents/Guardian Information: <span1
                                                    class="urdu-text" style="font-size: 22px;">(دلہن کے والدین/سرپرست کی
                                                    معلومات)</span1>
                                            </h2>
                                        </div>
                                        <div class="col-3">
                                            <p class="steps">Step 2 - 6</p>
                                        </div>
                                    </div>


                         <label class="fieldlabels"> Guardian Type (سرپرست کی قسم):
                                    <span> * <span>
                                  </label>
                                  <select id="guardian_type" name="guardian_type" class="form-control" required style="background-color:#eceff1" onchange="showDiv(this)">
                                      <option disabled selected value="">Select One Option</option>
                                      <option value="Father">Father</option>
                                      <option value="Mother">Mother</option>
                                      <option value="Guardian">Guardian</option>
                                    </select>

                             <div id="father" style="display:none;">

                                    <label class="fieldlabels">Father Name <span1 class="urdu-text"
                                            style="font-size: 22px;">(والد کا نام):</span1>
                                        <span> * <span>
                                    </label>

                                    <input type="text" name="bride_father_name" placeholder="Enter Father Name" oninput="validateInput(event)"
                                        value ="" />

                                    <label class="fieldlabels">Father CNIC <span1 class="urdu-text"
                                            style="font-size: 22px;">(والد کا قومی شناختی کارڈ نمبر):</span1>
                                        <span> * <span>
                                    </label>


                                    <input type="number" name="bride_father_cnic" min="1000000000000" max="9999999999999"  oninput="checkLength(this)"
                                        maxlength="13"
                                        value =""
                                        placeholder="Enter Father CNIC" />

                                </div>


                             <div id="mother" style="display:none;">

                                    <label class="fieldlabels">Mother Name <span1 class="urdu-text"
                                            style="font-size: 22px;">(والدہ کا نام):</span1>
                                        <span> * <span>
                                    </label>

                                    <input type="text" name="bride_mother_name" placeholder="Enter Mother Name" oninput="validateInput(event)"
                                        value ="" />

                                    <label class="fieldlabels">Mother CNIC <span1 class="urdu-text"
                                            style="font-size: 22px;">(والدہ کا قومی شناختی کارڈ نمبر):</span1>
                                        <span> * <span>
                                    </label>

                                    <input type="number" name="bride_mother_cnic" maxlength="13" min="1000000000000" max="9999999999999"  oninput="checkLength(this); validateEvenLastDigit(this);"

                                        value =""
                                        placeholder="Enter Mother CNIC" />

                                </div>

                                <div id="guardian" style="display:none;">

                                    <label class="fieldlabels">Guardian Name <span1 class="urdu-text"
                                            style="font-size: 22px;">(سرپرست کا نام):</span1>
                                    </label>

                                    <input type="text" name="bride_guardian_name" placeholder="Enter Guardian Name" oninput="validateInput(event)"
                                        value ="" />

                                    <label class="fieldlabels">Guardian CNIC <span1 class="urdu-text"
                                            style="font-size: 22px;">(سرپرست کا قومی شناختی کارڈ نمبر):</span1>
                                    </label>

                                    <input type="number" name="bride_guardian_cnic" min="1000000000000" max="9999999999999"  oninput="checkLength(this)"
                                        maxlength="13"
                                        value =""
                                        placeholder="Enter Guardian CNIC" />


                                    <label class="fieldlabels">Guardian Relation <span1 class="urdu-text"
                                            style="font-size: 22px;">( سرپرست سے رشتہ):</span1>
                                    </label>
                                    <input type="text" name="brelation" class="form-control"
                                        value ="" oninput="validateInput(event)"
                                        placeholder="Enter Guardian Relation">

                                </div>

                                    <label class="fieldlabels">Contact No <span1 class="urdu-text"
                                            style="font-size: 22px;">(فون نمبر):</span1>
                                        <span> * <span>
                                    </label>

                                    <input type="number" name="bcontact" class="form-control" min="00000000000" max="99999999999"  oninput="checkPhoneLength(this)"
                                 value =""
                                        placeholder="Enter contact Number" maxlength="11" required />


                                    <label class="fieldlabels">Source of Income <span1 class="urdu-text"
                                            style="font-size: 22px;">(آمدنی کا ذریعہ):</span1>
                                    </label>

                                    <input type="text" name="bsource" placeholder="Enter Source of Income" oninput="validateInput(event)"
                                        value ="" />

                                    <label class="fieldlabels">Monthly Income <span1 class="urdu-text"
                                            style="font-size: 22px;">(ماہانہ آمدنی):</span1>
                                    </label>

                                    <select name="bincome"  id="bincome" class="form-control" placeholder="" style="background-color:#eceff1">
                                        <option disabled selected
                                            style="text-align: left;">Select One Option(واحد
                                            آپشن منتخب کریں)
                                        </option>
                                        <option
                                            value="0">0</option>
                                        <option
                                            value="1-20k">1-20k</option>
                                        <option
                                            value="21k-40k">21k-40k</option>
                                        <option
                                            value="41k-60k">41k-60k</option>
                                        <option
                                            value="61k and above">61k and
                                            above</option>
                                    </select>

                                    <label class="fieldlabels">Residential Address <span1 class="urdu-text"
                                            style="font-size: 22px;">(موجودہ پتہ):</span1>
                                        <span> * <span>
                                    </label>

                                    <input type="text" name="braddress" placeholder="Enter Residential Address" oninput="validateAddress(event)"
                                        value ="" required />

                                    <label class="fieldlabels">Permanent Address <span1 class="urdu-text"
                                            style="font-size: 22px;">(مستقل پتہ):</span1>
                                        <span> * <span>
                                    </label>

                                    <input type="text" name="bpaddress" placeholder="Enter Permanent Address" oninput="validateAddress(event)"
                                        value ="" required />




                                </div> <input type="button" name="next" class="next action-button"
                                    value="Save & Next" />

                                <input type="button" name="previous" class="previous action-button-previous"
                                    style="" value="Previous" />
                            </fieldset>



                                <fieldset id="step3">

                                    <div class="form-card">
                                        <div class="row">
                                            <div class="col-9">
                                                <h2 class="fs-title">Groom Information <span1 class="urdu-text"
                                                        style="font-size: 22px;">(دلہا کی ذاتی معلومات):</span1>
                                                </h2>
                                            </div>
                                            <div class="col-3">
                                                <p class="steps">Step 3 - 6</p>
                                            </div>
                                        </div>

                                        <label class="fieldlabels">Groom Name <span1 class="urdu-text"
                                                style="font-size: 22px;">(دلہا کا نام):</span1>
                                            <span> * <span>
                                        </label>
                                        <input type="text" name="groom_name" placeholder="Enter Groom's Full Name" oninput="validateInput(event)"
                                            value ="" required />

                                        <label class="fieldlabels">Groom CNIC <span1 class="urdu-text"
                                                style="font-size: 22px;">(دلہے کا قومی شناختی کارڈ نمبر): </span1> <span> *
                                                <span>
                                        </label>
                                        <input type="number" name="groom_cnic" min="1000000000000" max="9999999999999"  oninput="checkLength(this)"
                                            value =""
                                            placeholder="Enter Bride CNIC Without Dashes" class="form-control"
                                            maxlength="13" required>

                                        {{-- <label class="fieldlabels">Bride Contact No:
                                <span> * <span>
                              </label>
                              <input type="tel" name="bride_contact" id="contact" pattern="[0-9]{11}" class="form-control" placeholder="Enter Bride contact Number" maxlength="11" required> --}}

                                        <label class="fieldlabels">Date of Birth <span1 class="urdu-text"
                                                style="font-size: 22px;">(تاریخ پیدائش):</span1>
                                            <span> * <span>
                                        </label>
                                        <input type="date" name="groomdob" id="dob"
                                            value ="" class="form-control"
                                            required>

                                        <label class="fieldlabels">Age <span1 class="urdu-text" style="font-size: 22px;">
                                                (دلہے کی عمر):</span1>
                                            <span> * <span>
                                        </label>
                                        <input type="number" name="gage" id="age" class="form-control"
                                            placeholder="Enter Age" value =""
                                            required>


                                        <label class="fieldlabels">Qualification <span1 class="urdu-text"
                                                style="font-size: 22px;"> (تعلیم):</span1>
                                        </label>
                                        <select id="dropdown" name="gqualification" class="form-control" style="background-color:#eceff1">


                                            <option disabled selected
                                            style="text-align: left;"> Select One Option (واحد
                                            آپشن منتخب کریں)
                                        </option>

                                        @foreach ($qualification as $qua)
                                        <option value="{{ $qua->id }}">{{ $qua->name }}</option>
                                    @endforeach


                                    </select>


                                    </div> <input type="button" name="next" class="next action-button"
                                        value="Save & Next" />
                                    <input type="button" name="previous" class="previous action-button-previous"
                                        value="Previous" />
                                </fieldset>

                                <fieldset id="step4">
                                    <div class="form-card">
                                        <div class="row">
                                            <div class="col-9">
                                                <h2 class="fs-title">Groom Parents/Guardian Information: <span1
                                                        class="urdu-text" style="font-size: 22px;">(دلہے کے والدین/سرپرست
                                                        کی معلومات)</span1>
                                                </h2>
                                            </div>
                                            <div class="col-3">
                                                <p class="steps">Step 4 - 6</p>
                                            </div>
                                        </div>

                                        <label class="fieldlabels"> Guardian Type (سرپرست کی قسم):
                                            <span> * <span>
                                          </label>
                                          <select id="groom_guardian_type" name="groom_guardian_type" class="form-control" required style="background-color:#eceff1" onchange="showGuardian(this)">
                                              <option disabled selected value="">Select One Option</option>
                                              <option value="Father">Father</option>
                                              <option value="Mother">Mother</option>
                                              <option value="Guardian">Guardian</option>
                                            </select>


                                            <div id="groomfather" style="display:none;">

                                        <label class="fieldlabels">Father Name <span1 class="urdu-text"
                                                style="font-size: 22px;">(والد کا نام):</span1>
                                            <span> * <span>
                                        </label>

                                        <input type="text" name="groom_father_name"
                                            value ="" oninput="validateInput(event)"
                                            placeholder="Enter Father Name" />

                                        <label class="fieldlabels">Father CNIC <span1 class="urdu-text"
                                                style="font-size: 22px;">(والد کا قومی شناختی کارڈ نمبر):</span1>
                                            <span> * <span>
                                        </label>

                                        <input type="number" name="groom_father_cnic" min="1000000000000" max="9999999999999"  oninput="checkLength(this)"
                                            value =""
                                            placeholder="Enter Father CNIC" pattern="[1-9]{1}[0-9]{12}" maxlength="13"
                                         />

                                    </div>

                                    <div id="groommother" style="display:none;">


                                        <label class="fieldlabels"> Mother Name <span1 class="urdu-text"
                                                style="font-size: 22px;">(والدہ کا نام):</span1>
                                            <span> * <span>
                                        </label>

                                        <input type="text" name="groom_mother_name" placeholder="Enter Mother Name" oninput="validateInput(event)"
                                            value ="" />

                                        <label class="fieldlabels"> Mother CNIC <span1 class="urdu-text"
                                                style="font-size: 22px;">(والدہ کا قومی شناختی کارڈ نمبر):</span1>
                                            <span> * <span>
                                        </label>

                                        <input type="number" name="groom_mother_cnic" min="1000000000000" max="9999999999999"  oninput="checkLength(this); validateEvenLastDigit(this);"
                                         maxlength="13"
                                            value =""
                                            placeholder="Enter Mother CNIC" />

                                    </div>

                                    <div id="groomguardian" style="display:none;">

                                        <label class="fieldlabels"> Guardian Name <span1 class="urdu-text"
                                                style="font-size: 22px;">(سرپرست کا نام):</span1>
                                            <span> * <span>
                                        </label>

                                        <input type="text"
                                            name="groom_guardian_name"value="" oninput="validateInput(event)"
                                            placeholder="Enter Guardian Name" />

                                        <label class="fieldlabels"> Guardian CNIC <span1 class="urdu-text"
                                                style="font-size: 22px;">(سرپرست کا قومی شناختی کارڈ نمبر):</span1>
                                            <span> * <span>
                                        </label>

                                        <input type="number" name="groom_guardian_cnic" min="1000000000000" max="9999999999999"  oninput="checkLength(this)"
                                            value =""
                                            placeholder="Enter Guardian CNIC" />


                                        <label class="fieldlabels"> Guardian Relation <span1 class="urdu-text"
                                                style="font-size: 22px;">( سرپرست سے رشتہ):</span1>
                                            <span> * <span>
                                        </label>
                                        <input type="text" name="grelation" class="form-control"
                                            value ="" oninput="validateInput(event)"
                                            placeholder="Enter Guardian Relation">

                                    </div>

                                        <label class="fieldlabels">Contact No <span1 class="urdu-text"
                                                style="font-size: 22px;">(فون نمبر):</span1>
                                            <span> * <span>
                                        </label>

                                        <input type="number" name="gcontact" id="contact" min="00000000000" max="99999999999"  oninput="checkPhoneLength(this)"
                                            class="form-control"
                                            value =""
                                            placeholder="Enter contact Number" maxlength="11" required />

                                        <label class="fieldlabels">Source of Income <span1 class="urdu-text"
                                                style="font-size: 22px;">(آمدنی کا ذریعہ):</span1>
                                            <span> * <span>
                                        </label>

                                        <input type="text" name="gsource" placeholder="Enter Source of Income" oninput="validateInput(event)"
                                            value ="" />

                                        <label class="fieldlabels">Monthly Income <span1 class="urdu-text"
                                                style="font-size: 22px;">(ماہانہ آمدنی):</span1>
                                        </label>

                                        <select name="gincome"  id="gincome" class="form-control" placeholder="" style="background-color:#eceff1">
                                            <option disabled selected
                                                style="text-align: left;">Select One Option(واحد
                                                آپشن منتخب کریں)
                                            </option>
                                            <option
                                                value="0">0</option>
                                            <option
                                                value="1-20k">1-20k</option>
                                            <option
                                                value="21k-40k">21k-40k</option>
                                            <option
                                                value="41k-60k">41k-60k</option>
                                            <option
                                                value="61k and above">61k and
                                                above</option>
                                        </select>

                                        <label class="fieldlabels">Residential Address <span1 class="urdu-text"
                                                style="font-size: 22px;">(موجودہ پتہ):</span1>
                                            <span> * <span>
                                        </label>

                                        <input type="text" name="graddress" placeholder="Enter Residential Address" oninput="validateAddress(event)"
                                            value ="" required />

                                        <label class="fieldlabels">Permanent Address <span1 class="urdu-text"
                                                style="font-size: 22px;">(مستقل پتہ): </span1>
                                            <span> * <span>
                                        </label>

                                        <input type="text" name="gpaddress" placeholder="Enter Permanent Address" oninput="validateAddress(event)"
                                            value ="" required />


                                    </div> <input type="button" name="next" class="next action-button"
                                        value="Save & Next" />
                                    <input type="button" name="previous" class="previous action-button-previous"
                                        value="Previous" />
                                </fieldset>


                                <fieldset id="step5">
                                    <input type="hidden" name="useridcheck" id="useridcheck" value="" />

                                    <div class="form-card">
                                        <div class="row">
                                            <div class="col-9">
                                                <h2 class="fs-title"> Upload Attachments (Png, Jpeg, Jpg) <span1 class="urdu-text" style="font-size: 22px;">(منسلکات):</span1></h2>
                                            </div>
                                            <div class="col-3">
                                                <p class="steps">Step 5 - 6</p>
                                            </div>
                                        </div>

                                        <div class=" col-md-12">
                                            <label class="d-flex" for="bride_profile">Upload Bride Profile Picture <span1 class="urdu-text" style="font-size: 22px;"> (دلہن کی تصویر): </span1><span> * </span>
                                                <img class="ml-1" style="display: none;" src="{{asset('/img/double-check.png')}}" width="20" height="20" alt="" id="marital_done"></label>
                                            <input type="file" name="bride_profile" id ="bride_profile"class="" placeholder="Enter place of issue" accept=".png,.jpg,.jpeg" required>
                                            <div id="size-bride"></div>
                                            <div class="invalid-feedback" id="error-marital"></div>

                                        </div>

                                        <div class=" col-md-12">
                                            <label class="d-flex" for="bridecnic">Upload Bride CNIC Front <span1 class="urdu-text" style="font-size: 22px;">(دلہن کا قومی شناختی کارڈ):</span1> <span> * </span>
                                                <img class="ml-1" style="display: none;" src="{{asset('/img/double-check.png')}}" width="20" height="20" alt="" id="marital_done"></label>
                                            <input type="file" name="bridecnic" class="" id="bridecnic" placeholder="Enter place of issue" accept=".png,.jpg,.jpeg" required>
                                            <div class="size-marital"></div>
                                            <div class="invalid-feedback" id="error-marital"></div>

                                        </div>

                                        <div class=" col-md-12">
                                            <label class="d-flex" for="bridecnicback">Upload Bride CNIC Back <span1 class="urdu-text" style="font-size: 22px;">(دلہن کا قومی شناختی کارڈ): </span1><span> * </span>
                                                <img class="ml-1" style="display: none;" src="{{asset('/img/double-check.png')}}" width="20" height="20" alt="" id="marital_done"></label>
                                            <input type="file" name="bridecnicback" class="" id="bridecnicback" placeholder="Enter place of issue" accept=".png,.jpg,.jpeg" required>
                                            <div class="size-marital"></div>
                                            <div class="invalid-feedback" id="error-marital"></div>

                                        </div>

                                        <div style="display:none;" id="bridef">

                                        <div class=" col-md-12">
                                            <label class="d-flex" for="bridefathercnic">Upload Bride Father's CNIC Front <span1 class="urdu-text" style="font-size: 22px;">(دلہن کے والد کا قومی شناختی کارڈ):</span1> <span> * </span>
                                                <img class="ml-1" style="display: none;" src="{{asset('/img/double-check.png')}}" width="20" height="20" alt="" id="marital_done"></label>
                                            <input type="file" name="bridefathercnic" id="bridefathercnic" class="" placeholder="Enter place of issue" accept=".png,.jpg,.jpeg">
                                            <div class="size-marital"></div>
                                            <div class="invalid-feedback" id="error-marital"></div>

                                        </div>

                                        <div class=" col-md-12">
                                            <label class="d-flex" for="bridefathercnicback">Upload Bride Father's CNIC Back <span1 class="urdu-text" style="font-size: 22px;">(دلہن کے والد کا قومی شناختی کارڈ):</span1> <span> * </span>
                                                <img class="ml-1" style="display: none;" src="{{asset('/img/double-check.png')}}" width="20" height="20" alt="" id="marital_done"></label>
                                            <input type="file" name="bridefathercnicback" id="bridefathercnicback" class="" placeholder="Enter place of issue" accept=".png,.jpg,.jpeg">
                                            <div class="size-marital"></div>
                                            <div class="invalid-feedback" id="error-marital"></div>

                                        </div>
                                    </div>

                                    <div style="display:none;" id="bridem">

                                        <div class=" col-md-12">
                                            <label class="d-flex" for="bridemothercnic">Upload Bride Mother's CNIC Front <span1 class="urdu-text" style="font-size: 22px;">(دلہن کی والدہ کا قومی شناختی کارڈ): </span1><span> * </span>
                                                <img class="ml-1" style="display: none;" src="{{asset('/img/double-check.png')}}" width="20" height="20" alt="" id="marital_done"></label>
                                            <input type="file" name="bridemothercnic"  id="bridemothercnic" class="" placeholder="Enter place of issue" accept=".png,.jpg,.jpeg">
                                            <div class="size-marital"></div>
                                            <div class="invalid-feedback" id="error-marital"></div>

                                        </div>

                                        <div class=" col-md-12">
                                            <label class="d-flex" for="bridemothercnic">Upload Bride Mother's CNIC Back <span1 class="urdu-text" style="font-size: 22px;">(دلہن کی والدہ کا قومی شناختی کارڈ): </span1><span> * </span>
                                                <img class="ml-1" style="display: none;" src="{{asset('/img/double-check.png')}}" width="20" height="20" alt="" id="marital_done"></label>
                                            <input type="file" name="bridemothercnicback"  id="bridemothercnicback" class="" placeholder="Enter place of issue" accept=".png,.jpg,.jpeg">
                                            <div class="size-marital"></div>
                                            <div class="invalid-feedback" id="error-marital"></div>

                                        </div>
                                    </div>


                                    <div style="display:none;" id="brideg">

                                        <div class=" col-md-12">
                                            <label class="d-flex" for="brideguardiancnic">Upload Bride Guardian's CNIC Front <span1 class="urdu-text" style="font-size: 22px;"> (دلہن کے سرپرست کا قومی شناختی کارڈ):</span1> <span> * </span>
                                                <img class="ml-1" style="display: none;" src="{{asset('/img/double-check.png')}}" width="20" height="20" alt="" id="marital_done"></label>
                                            <input type="file" name="brideguardiancnic" id="brideguardiancnic" class="" placeholder="Enter place of issue" accept=".png,.jpg,.jpeg">
                                            <div class="size-marital"></div>
                                            <div class="invalid-feedback" id="error-marital"></div>

                                        </div>

                                        <div class=" col-md-12">
                                            <label class="d-flex" for="brideguardiancnicback">Upload Bride Guardian's CNIC Back <span1 class="urdu-text" style="font-size: 22px;">(دلہن کے سرپرست کا قومی شناختی کارڈ):</span1> <span> * </span>
                                                <img class="ml-1" style="display: none;" src="{{asset('/img/double-check.png')}}" width="20" height="20" alt="" id="marital_done"></label>
                                            <input type="file" name="brideguardiancnicback" id="brideguardiancnicback" class="" placeholder="Enter place of issue" accept=".png,.jpg,.jpeg">
                                            <div class="size-marital"></div>
                                            <div class="invalid-feedback" id="error-marital"></div>

                                        </div>
                                    </div>

                                        <div class=" col-md-12">
                                            <label class="d-flex" for="groom_profile">Upload Groom Profile Picture <span1 class="urdu-text" style="font-size: 22px;"> (دلہا کی تصویر): </span1><span> * </span>
                                                <img class="ml-1" style="display: none;" src="{{asset('/img/double-check.png')}}" width="20" height="20" alt="" id="marital_done"></label>
                                            <input type="file" id="groom_profile" name="groom_profile" class="" placeholder="Enter place of issue" accept=".png,.jpg,.jpeg" required>
                                            <div class="size-marital"></div>
                                            <div class="invalid-feedback" id="error-marital"></div>

                                        </div>

                                        <div class=" col-md-12">
                                            <label class="d-flex" for="groomcnic">Upload Groom CNIC Front <span1 class="urdu-text" style="font-size: 22px;"> (دلہے کا قومی شناختی کارڈ):</span1> <span> * </span>
                                                <img class="ml-1" style="display: none;" src="{{asset('/img/double-check.png')}}" width="20" height="20" alt="" id="marital_done"></label>
                                            <input type="file" name="groomcnic" id="groomcnic" class="" placeholder="Enter place of issue" accept=".png,.jpg,.jpeg" required>
                                            <div class="size-marital"></div>
                                            <div class="invalid-feedback" id="error-marital"></div>

                                        </div>

                                        <div class=" col-md-12">
                                            <label class="d-flex" for="groomcnic">Upload Groom CNIC Back <span1 class="urdu-text" style="font-size: 22px;"> (دلہے کا قومی شناختی کارڈ): </span1><span> * </span>
                                                <img class="ml-1" style="display: none;" src="{{asset('/img/double-check.png')}}" width="20" height="20" alt="" id="marital_done"></label>
                                            <input type="file" name="groomcnicback" id="groomcnicback" class="" placeholder="Enter place of issue" accept=".png,.jpg,.jpeg" required>
                                            <div class="size-marital"></div>
                                            <div class="invalid-feedback" id="error-marital"></div>

                                        </div>

                                        <div style="display:none;" id="groomf">

                                        <div class=" col-md-12">
                                            <label class="d-flex" for="groomfathercnic">Upload Groom Father's CNIC Front <span1 class="urdu-text" style="font-size: 22px;">(دلہے کے والد کا قومی شناختی کارڈ):</span1> <span> * </span>
                                                <img class="ml-1" style="display: none;" src="{{asset('/img/double-check.png')}}" width="20" height="20" alt="" id="marital_done"></label>
                                            <input type="file" name="groomfathercnic" id="groomfathercnic" class="" placeholder="Enter place of issue" accept=".png,.jpg,.jpeg">
                                            <div class="size-marital"></div>
                                            <div class="invalid-feedback" id="error-marital"></div>

                                        </div>

                                        <div class=" col-md-12">
                                            <label class="d-flex" for="groomfathercnicback">Upload Groom Father's CNIC Back <span1 class="urdu-text" style="font-size: 22px;">(دلہے کے والد کا قومی شناختی کارڈ):</span1> <span> * </span>
                                                <img class="ml-1" style="display: none;" src="{{asset('/img/double-check.png')}}" width="20" height="20" alt="" id="marital_done"></label>
                                            <input type="file" name="groomfathercnicback" id="groomfathercnicback" class="" placeholder="Enter place of issue" accept=".png,.jpg,.jpeg" >
                                            <div class="size-marital"></div>
                                            <div class="invalid-feedback" id="error-marital"></div>

                                        </div>
                                    </div>


                                    <div style="display:none;" id="groomm">

                                        <div class=" col-md-12">
                                            <label class="d-flex" for="groommothercnic">Upload Groom Mother's CNIC Front <span1 class="urdu-text" style="font-size: 22px;"> (دلہے کی والدہ کا قومی شناختی کارڈ): </span1><span> * </span>
                                                <img class="ml-1" style="display: none;" src="{{asset('/img/double-check.png')}}" width="20" height="20" alt="" id="marital_done"></label>
                                            <input type="file" name="groommothercnic" id="groommothercnic" class="" placeholder="Enter place of issue" accept=".png,.jpg,.jpeg">
                                            <div class="size-marital"></div>
                                            <div class="invalid-feedback" id="error-marital"></div>

                                        </div>

                                        <div class=" col-md-12">
                                            <label class="d-flex" for="groommothercnicback">Upload Groom Mother's CNIC Back <span1 class="urdu-text" style="font-size: 22px;">(دلہے کی والدہ کا قومی شناختی کارڈ): </span1><span> * </span>
                                                <img class="ml-1" style="display: none;" src="{{asset('/img/double-check.png')}}" width="20" height="20" alt="" id="marital_done"></label>
                                            <input type="file" name="groommothercnicback" id="groommothercnicback" class="" placeholder="Enter place of issue" accept=".png,.jpg,.jpeg">
                                            <div class="size-marital"></div>
                                            <div class="invalid-feedback" id="error-marital"></div>

                                        </div>
                                    </div>

                                    <div style="display:none;" id="groomg">


                                        <div class=" col-md-12">
                                            <label class="d-flex" for="groomguardiancnic">Upload Groom Guardian's CNIC Front <span1 class="urdu-text" style="font-size: 22px;">(دلہے کے سرپرست کا قومی شناختی کارڈ): </span1><span> * </span>
                                                <img class="ml-1" style="display: none;" src="{{asset('/img/double-check.png')}}" width="20" height="20" alt="" id="marital_done"></label>
                                            <input type="file" name="groomguardiancnic" id="groomguardiancnic"  class="" placeholder="Enter place of issue" accept=".png,.jpg,.jpeg">
                                            <div class="size-marital"></div>
                                            <div class="invalid-feedback" id="error-marital"></div>


                                        </div>

                                        <div class=" col-md-12">
                                            <label class="d-flex" for="groomguardiancnicback">Upload Groom Guardian's CNIC Back <span1 class="urdu-text" style="font-size: 22px;">(دلہے کے سرپرست کا قومی شناختی کارڈ):</span1> <span> * </span>
                                                <img class="ml-1" style="display: none;" src="{{asset('/img/double-check.png')}}" width="20" height="20" alt="" id="marital_done"></label>
                                            <input type="file" name="groomguardiancnicback" id="groomguardiancnicback"  class="" placeholder="Enter place of issue" accept=".png,.jpg,.jpeg">
                                            <div class="size-marital"></div>
                                            <div class="invalid-feedback" id="error-marital"></div>

                                        </div>

                                    </div>


                                        {{-- <div class=" col-md-12">
                                            <label class="d-flex" for="disable">Disability Certificate <span1 class="urdu-text" style="font-size: 22px;">( معذوری کا سرٹیفکیٹ): </span1><span> * </span>
                                                <img class="ml-1" style="display: none;" src="{{asset('/img/double-check.png')}}" width="20" height="20" alt="" id="marital_done"></label>
                                            <input type="file" name="disable" id="disable" class="" placeholder="Enter place of issue" accept=".png,.jpg,.jpeg">
                                            <div class="size-marital"></div>
                                            <div class="invalid-feedback" id="error-marital"></div>

                                        </div> --}}



                                    </div> <input type="button" name="next" class="next action-button" value="Save & Next" />

                                    <input type="button" name="previous" class="previous action-button-previous" value="Previous" />
                                </fieldset>


{{--
                            <div id="loader" style="display:none;" >
                        <img src="{{asset('/images/done.png')}}" alt="" id="done">
                        <div id="spinner">
                            <div class="spinner-border " role="status" >
                                <span class="sr-only">Loading...</span>
                            </div>
                            <div id="loader-percent" style="font-weight:bold;margin-top:10px;">Please Wait</div>
                        </div>
                    </div> --}}


                            <fieldset id="step6">
                                <div class="form-card">
                                    <div class="row">
                                        <div class="col-7">
                                            <h2 class="fs-title">Affidavite:</h2>
                                        </div>
                                        <div class="col-5">
                                            <p class="steps">Step 6 - 6</p>
                                        </div>
                                    </div>
                                    <h2 class="purple-text text-center fs-title urdu-text" style="font-size: 32px;">
                                        <strong>بیانِ حلفی</strong>
                                    </h2> <br>
                                    <div class="row justify-content-right">
                                        <div class="fs-title col-12 text-right urdu-text" style="font-size: 28px;">
                                            میں غیر شادی شدہ ہوں اور میرا کوئی مجرمانہ ریکارڈ نہیں ہے۔ •
                                            <br>میں سوشل ویلفئیر ڈیپارٹمنٹ، حکومت پنجاب کے زیر اہتمام مشترکہ شادی پروگرام سے
                                            واقف ہوں۔ •
                                            <br>
                                            میں رضاکارانہ طور پر مذکورہ پروگرام میں شرکت کرنے میں اپنی دلچسپی کا اظہار کرتی
                                            ہوں۔ •
                                            <br>میں سوشل ویلفئیر ڈیپارٹمنٹ کے زیر اہتمام تقریب میں شرکت کے لئے راضی ہوں۔ •
                                            <br>میں تصدیق کرتی ہوں کہ میری پہلے شادی نہیں ہوئی ہے اور میں پروگرام میں شرکت
                                            کرنے کی اہل ہوں۔ •
                                            <br> میں سوشل ویلفئیر ڈیپارٹمنٹ کو درکار معلومات اور دستاویزات فراہم کرنے کی
                                            پابند ہوں گی۔ •
                                            <br>میں سمجھتی ہوں کہ غلط بیانی یا حقائق کو چھپانے کی وجہ سے میری پروگرام میں
                                            شرکت منسوخ ہو سکتی ہے۔ •
                                            <br>

                                            <br><br>


                                            <div class="form-check form-check-inline fs-title"
                                                style="display: inline-flex !important">
                                                <label class="form-check-label urdu-text text-right"
                                                    style="font-weight: bold !important; font-size: 28px;">
                                                    میں یہاں اس بات کی تصدیق کرتی ہوں کہ اس حلف نامے کے مندرجات میرے بہترین
                                                    علم اور یقین کے مطابق درست ہیں۔
                                                </label>

                                                <form action="{{ route('serviceprovider.storecheck') }}"
                                                    method="POST" enctype="multipart/form-data">
                                                    @csrf

                                                    <input type="hidden" name="useridfile" id="useridfile" value=""/>


                                                    <input type="checkbox" name="confirmation" value="1" required
                                                        class="form-check-input">
                                            </div>


                                        </div>
                                    </div>

                                </div>

                                {{-- <input type="button" name="next" class="next action-button" value="Submit Completely" /> --}}



                                <input type="submit" name="submit" class="action-button" value="Submit" />
                                <input type="button" name="previous" class="previous action-button-previous"
                                    value="Previous" />
                            </fieldset>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- partial -->

        <script src='https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js'></script>
        <script src='https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js'></script>


        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/compressorjs@1.1.1/dist/compressor.min.js"></script>

        <script>
            $(document).ready(function() {

                var user_id = null;

                $('.next').click(function(e) {
                    e.preventDefault();

                    // Get the current step value
                    let currentStep = parseInt($('#step').val());

                    // Check if step equals 5 to show the loader
                    if (currentStep === 5) {
                        $('#loadingDiv').show();
                    }

                    // Create a FormData object to handle file inputs
                    let formData = new FormData();

                    // Append form data and file inputs to FormData object
                    $('#step' + currentStep + ' :input').each(function() {
                        if (this.type === 'file' && this.files.length > 0) {
                            formData.append(this.name, this.files[0]);
                        } else {
                            formData.append(this.name, $(this).val());
                        }
                    });

                    // Add the current step and CSRF token
                    formData.append('step', currentStep);
                    formData.append('_token', '{{ csrf_token() }}');

                    if (user_id) {
                        console.log(user_id)
            formData.append('user_id', user_id);
            const userIdInput = document.getElementById('useridcheck'); // Get the input field
    if (userIdInput) {
        userIdInput.value = user_id; // Update the input field value
    }

        }


                    // Send AJAX request
                    $.ajax({
                        url: "{{ route('store.dheeraniform') }}",
                        type: "POST",
                        data: formData,
                        processData: false, // Don't process the data
                        contentType: false,
                        success: function(response) {

                            if (currentStep === 1 && response.user_id) {
    user_id = response.user_id;
    const userIdInput = document.getElementById('useridfile'); // Updated to match the correct input field ID
    if (userIdInput) {
        userIdInput.value = user_id; // Update the input field value
    } else {
        console.error("Input field with id 'useridfile' not found.");
    }
}

                            alert('Step ' + currentStep + ' saved successfully!');

                            // Move to the next step
                            $('#step').val(currentStep + 1);
                            $('#step' + currentStep).hide();
                            $('#step' + (currentStep + 1)).show();

                            // Hide the loader if it was shown
                            if (currentStep === 5) {
                                $('#loadingDiv').fadeOut(2000, function() {
                                    $('#loadingDiv').hide();
                                });
                            }
                        },
                        error: function(response) {
                            console.log(response.responseText)
                            alert('Error: ' + response.responseText);

                            // Hide the loader in case of error
                            if (currentStep === 5) {
                                $('#loadingDiv').hide();
                            }
                        }
                    });
                });

                $('.previous').click(function() {
                    let currentStep = parseInt($('#step').val());

                    // Move to the previous step
                    $('#step').val(currentStep - 1);
                    $('#step' + currentStep).hide();
                    $('#step' + (currentStep - 1)).show();
                });
            });
        </script>



        {{-- <script>
    document.getElementById('contact').addEventListener('input', function () {
        var contactInput = this.value;
        var errorMessage = document.getElementById('error-message');

        if (contactInput.length === 11 && /^[1-9][0-9]{10}$/.test(contactInput)) {
            errorMessage.style.display = 'none';
        }
    });
</script> --}}


        <script>
            $(document).ready(function() {

                $('#district').on('change', function() {

                    var district_id = this.value;

                    console.log(district_id)

                    $.ajax({

                        url: "{{ url('get-tehsils') }}",

                        type: "GET",

                        data: {

                            district_id: district_id,

                            _token: '{{ csrf_token() }}'

                        },

                        dataType: 'json',

                        success: function(result) {

                            $('#tehsil').html('<option value="">Select Tehsil Name</option>');

                            $.each(result.tehsils, function(key, value) {

                                $("#tehsil").append('<option value="' + value.id + '">' +

                                    value.tehsil_name + '</option>');

                            });

                        }

                    });

                });

            });
        </script>


    </body>

    </html>

    <script>
        $(document).ready(function() {

            var current_fs, next_fs, previous_fs; //fieldsets
            var opacity;
            var current = parseInt($('#step').val());
            var steps = $("fieldset").length;

            setProgressBar(current);

            $(".next").click(function() {

                current_fs = $(this).parent();
                next_fs = $(this).parent().next();
                var isValid = true;

                function validatePattern(input, pattern) {
                    var regex = new RegExp(pattern);
                    return regex.test(input.val());
                }
                current_fs.find("input[required], textarea[required], select[required]").each(function() {
                    if ($(this).is('input[type="file"]')) {
            if (this.files.length === 0) {
                isValid = false;
                $(this).addClass('error');
            } else {
                $(this).removeClass('error');
            }
        } else {
            if ($(this).val() === '') {
                isValid = false;
                $(this).addClass('error');
            } else {
                $(this).removeClass('error');
            }
        }
    });





                var guardianType = $('#guardian_type').val();

var brideFather = $('#bride_father_name');
var brideFatherCnic = $('#bride_father_cnic');
var brideMother = $('#bride_mother_name');
var brideMotherCnic = $('#bride_mother_cnic');
var brideguardian = $('#bride_guardian_name');
var brideguardianCnic = $('#bride_guardian_cnic');


// Clear previous error classes
brideFather.removeClass('error');
brideFatherCnic.removeClass('error');
brideMother.removeClass('error');
brideMotherCnic.removeClass('error');
brideguardian.removeClass('error');
brideguardianCnic.removeClass('error');


if (guardianType === 'Father') {

    // Check if Father's name and CNIC are filled
    if (brideFather.val() === '') {


        brideFather.addClass('error'); // Highlight error
        alert('Please enter a value for the Father\'s name.');
        brideFather.focus();
        return false;
    }
    if (brideFatherCnic.val() === '') {
        brideFatherCnic.addClass('error'); // Highlight error
        alert('Please enter a value for the Father\'s CNIC.');
        brideFatherCnic.focus();
        return false;
    }
} else if (guardianType === 'Mother') {
    // Check if Mother's name and CNIC are filled
    if (brideMother.val()=== '') {
        brideMother.addClass('error'); // Highlight error
        alert('Please enter a value for the Mother\'s name.');
        brideMother.focus();
        return false;
    }
    if (brideMotherCnic.val() === '') {
        brideMotherCnic.addClass('error'); // Highlight error
        alert('Please enter a value for the Mother\'s CNIC.');
        brideMotherCnic.focus();
        return false;
    }
    }

    else if (guardianType === 'Guardian') {
    // Check if Mother's name and CNIC are filled
    if (brideguardian.val() === '') {
        brideguardian.addClass('error'); // Highlight error
        alert('Please enter a value for the Guardian\'s name.');
        brideguardian.focus();
        return false;
    }
    if (brideguardianCnic.val() === '') {
        brideguardianCnic.addClass('error'); // Highlight error
        alert('Please enter a value for the Guardian\'s CNIC.');
        brideguardianCnic.focus();
        return false;
    }
}


var GroomguardianType = $('#groom_guardian_type').val();

var groomFather = $('#groom_father_name');
var groomFatherCnic = $('#groom_father_cnic');
var groomMother = $('#groom_mother_name');
var groomMotherCnic = $('#groom_mother_cnic');
var groomguardian = $('#groom_guardian_name');
var groomguardianCnic = $('#groom_guardian_cnic');



// Clear previous error classes
groomFather.removeClass('error');
groomFatherCnic.removeClass('error');
groomMother.removeClass('error');
groomMotherCnic.removeClass('error');
groomguardian.removeClass('error');
groomguardianCnic.removeClass('error');

// console.log(GroomguardianType)

if (GroomguardianType === 'Father') {


    if (groomFather.val() === '') {
        groomFather.addClass('error'); // Highlight error
        alert('Please enter a value for the Father\'s name.');
        groomFather.focus();
        return false;
    }
    if (groomFatherCnic.val() === '') {
        groomFatherCnic.addClass('error'); // Highlight error
        alert('Please enter a value for the Father\'s CNIC.');
        groomFatherCnic.focus();
        return false;
    }
} else if (GroomguardianType === 'Mother') {
    // Check if Mother's name and CNIC are filled
    if (groomMother.val() === '') {
        groomMother.addClass('error'); // Highlight error
        alert('Please enter a value for the Mother\'s name.');
        groomMother.focus();
        return false;
    }
    if (groomMotherCnic.val() === '') {
        groomMotherCnic.addClass('error'); // Highlight error
        alert('Please enter a value for the Mother\'s CNIC.');
        groomMotherCnic.focus();
        return false;
    }
    }

    else if (GroomguardianType === 'Guardian') {
    // Check if Mother's name and CNIC are filled
    if (groomguardian.val() === '') {
        groomguardian.addClass('error'); // Highlight error
        alert('Please enter a value for the Guardian\'s name.');
        groomguardian.focus();
        return false;
    }
    if (groomguardianCnic.val() === '') {
        groomguardianCnic.addClass('error'); // Highlight error
        alert('Please enter a value for the Guardian\'s CNIC.');
        groomguardianCnic.focus();
        return false;
    }
}

                current_fs.find("input[type=radio][required]").each(function() {
                    var name = $(this).attr('name');
                    if ($("input[name=" + name + "]:checked").length === 0) {
                        isValid = false;
                        $("input[name=" + name + "]").addClass('error');
                    } else {
                        $("input[name=" + name + "]").removeClass('error');
                    }
                });

                if (!isValid) {
                    alert('Please fill in all required fields');
                    return false;
                }
                //Add Class Active
                $("#progressbar li").eq($("fieldset").index(next_fs)).addClass("active");
                //show the next fieldset
                next_fs.show();
                //hide the current fieldset with style
                current_fs.animate({
                    opacity: 0
                }, {
                    step: function(now) {
                        // for making fielset appear animation
                        opacity = 1 - now;

                        current_fs.css({
                            'display': 'none',
                            'position': 'relative'
                        });
                        next_fs.css({
                            'opacity': opacity
                        });
                    },
                    duration: 500
                });
                setProgressBar(++current);
            });

            $(".previous").click(function() {

                current_fs = $(this).parent();
                previous_fs = $(this).parent().prev();

                //Remove class active
                $("#progressbar li").eq($("fieldset").index(current_fs)).removeClass("active");
                //show the previous fieldset
                previous_fs.show();

                //hide the current fieldset with style
                current_fs.animate({
                    opacity: 0
                }, {
                    step: function(now) {
                        // for making fielset appear animation
                        opacity = 1 - now;

                        current_fs.css({
                            'display': 'none',
                            'position': 'relative'
                        });
                        previous_fs.css({
                            'opacity': opacity
                        });
                    },
                    duration: 500
                });
                setProgressBar(--current);
            });

            function setProgressBar(curStep) {
                var percent = parseFloat(100 / steps) * curStep;
                percent = percent.toFixed();

                $(".progress-bar")
                    .css("width", percent + "%")
            }

            // $(".submit").click(function(){
            // return true;
            // })

        });
    </script>

<script>

    function showDiv(select) {
        var FatherDiv = document.getElementById("father");
        var MotherDiv = document.getElementById("mother");
        var GuardianDiv = document.getElementById("guardian");

        var bridefathercnic = document.getElementById("bridef");
        var bridemothercnic = document.getElementById("bridem");
        var brideguardiancnic = document.getElementById("brideg");



        if (select.value === "Father") {


            FatherDiv.style.display = "block";
            MotherDiv.style.display = "none";
            GuardianDiv.style.display = "none";

            bridefathercnic.style.display = "block";
            bridemothercnic.style.display = "none";
            brideguardiancnic.style.display = "none";


            const bridefather = document.querySelector('input[name="bridefathercnic"]');
                 bridefather.setAttribute('required', 'required');
                        const bridefatherback = document.querySelector('input[name="bridefathercnicback"]');
                 bridefatherback.setAttribute('required', 'required');

        } else if(select.value === "Mother"){

            FatherDiv.style.display = "none";
            MotherDiv.style.display = "block";
            GuardianDiv.style.display = "none";

            bridemothercnic.style.display = "block";
            bridefathercnic.style.display = "none";
            brideguardiancnic.style.display = "none";



            const bridemother = document.querySelector('input[name="bridemothercnic"]');
                 bridemother.setAttribute('required', 'required');
                        const bridemotherback = document.querySelector('input[name="bridemothercnicback"]');
                 bridemotherback.setAttribute('required', 'required');

        }

        else if(select.value === "Guardian"){
            FatherDiv.style.display = "none";
            MotherDiv.style.display = "none";
            GuardianDiv.style.display = "block";

            brideguardiancnic.style.display = "block";
            bridemothercnic.style.display = "none";
            bridefathercnic.style.display = "none";

            const brideguardian = document.querySelector('input[name="brideguardiancnic"]');
                 brideguardian.setAttribute('required', 'required');
                        const brideguardianback = document.querySelector('input[name="brideguardiancnicback"]');
                 brideguardianback.setAttribute('required', 'required');

        }

      }

    </script>

    <script>
    function showGuardian(select) {
        var groomFatherDiv = document.getElementById("groomfather");
        var groomMotherDiv = document.getElementById("groommother");
        var groomGuardianDiv = document.getElementById("groomguardian");

        var groomfathercnic = document.getElementById("groomf");
        var groommothercnic = document.getElementById("groomm");
        var groomguardiancnic = document.getElementById("groomg");




        if (select.value === "Father") {

            groomFatherDiv.style.display = "block";
            groomMotherDiv.style.display = "none";
            groomGuardianDiv.style.display = "none";


            groomfathercnic.style.display = "block";
            groommothercnic.style.display = "none";
            groomguardiancnic.style.display = "none";

            const groomfather = document.querySelector('input[name="groomfathercnic"]');
                 groomfather.setAttribute('required', 'required');
                        const groomfatherback = document.querySelector('input[name="groomfathercnicback"]');
                 groomfatherback.setAttribute('required', 'required');


        } else if(select.value === "Mother"){

            groomFatherDiv.style.display = "none";
            groomMotherDiv.style.display = "block";
            groomGuardianDiv.style.display = "none";

            groomfathercnic.style.display = "none";
            groommothercnic.style.display = "block";
            groomguardiancnic.style.display = "none";

            const groommother = document.querySelector('input[name="groommothercnic"]');
                 groommother.setAttribute('required', 'required');
                        const groommotherback = document.querySelector('input[name="groommothercnicback"]');
                 groommotherback.setAttribute('required', 'required');

        }

        else if(select.value === "Guardian"){

            groomFatherDiv.style.display = "none";
            groomMotherDiv.style.display = "none";
            groomGuardianDiv.style.display = "block";

            groomfathercnic.style.display = "none";
            groommothercnic.style.display = "none";
            groomguardiancnic.style.display = "block";

            const groomguardian = document.querySelector('input[name="groomguardiancnic"]');
                 groomguardian.setAttribute('required', 'required');
                        const groomguardianback = document.querySelector('input[name="groomguardiancnicback"]');
                 groomguardianback.setAttribute('required', 'required');

        }

      }

    </script>

<script>
    function validateInput(event) {
        const inputField = event.target;
        const regex = /^[A-Za-z\s]*$/; // Only A-Z, a-z, and spaces

        // Check the input value
        if (!regex.test(inputField.value)) {
            alert("Only English letters (A-Z, a-z) and spaces are allowed!");
            inputField.value = ""; // Clear the input if invalid
        }
    }
</script>

<script>
  function checkLength(input) {
    if (input.value.length > 13) {
      input.value = input.value.slice(0, 13); // Restrict to 13 digits
    }
  }
  function validateEvenLastDigit(input) {
        const cnic = input.value;
        if (cnic.length === 13) {  // Ensure it's 13 digits long before checking
            const lastDigit = parseInt(cnic[cnic.length - 1]);
            if (lastDigit % 2 !== 0) {
                alert("The last digit of CNIC must be even.");
                input.value = '';  // Clear input if validation fails
            }
        }
        }
</script>

<script>
    function checkPhoneLength(input) {
      if (input.value.length > 11) {
        input.value = input.value.slice(0, 11); // Restrict to 13 digits
      }
    }
  </script>

<script>
    function validateAddress(event) {
        const inputField = event.target;
        const regex = /^[A-Za-z0-9\s]*$/; // Only A-Z, a-z, 0-9, and spaces

        // Check the input value
        if (!regex.test(inputField.value)) {
            alert("Only English letters (A-Z, a-z), numbers (0-9), and spaces are allowed!");
            inputField.value = ""; // Clear the input if invalid
        }
    }
</script>

<script>
    function validateFileSize(input) {
        const file = input.files[0];
        const maxSize = 2 * 1024 * 1024; // 2MB in bytes

        if (file && file.size > maxSize) {
            alert("File size must be less than 2MB.");
            input.value = ""; // Clear the input
        }
    }
</script>

<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>



<script>
    $(document).ready(function() {
        $("#bridedob").datepicker({
            changeYear: true,
            yearRange: "1984:2024",
            minDate: new Date(1984, 0, 1), // Set the minimum date to January 1, 1984
            dateFormat: "yy-mm-dd", // Format to ensure the value is properly displayed
            onSelect: function(dateText) {
                $(this).val(dateText); // Fill the input field with the selected date
                calculateAge(dateText); // Call the function to calculate age
            }
        });

        function calculateAge(dateText) {
            const dob = new Date(dateText);
            const today = new Date();
            let bage = today.getFullYear() - dob.getFullYear();
            const monthDiff = today.getMonth() - dob.getMonth();

            if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < dob.getDate())) {
                bage--;
            }

            $("#bage").val(bage);

            // Check eligibility
            if (bage < 18) {
                alert("You are not eligible.");
                $("#bage").val(''); // Optionally clear age field if ineligible
            }
        }
    });
    </script>


@endsection
