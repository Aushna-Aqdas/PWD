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
        width: 100% !important;
    }

    span {
        color: red;
    }

    .fs-title {
        color: #4c0604;
        padding: 0 !important;

    }

    .container-fluid .container-wrap {
        margin-left: 13%;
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
        .container-fluid {
            margin-left: 0%;
        }
        .container-fluid .container-wrap {
            margin-left: 0%;
        }

        .row {
            flex: start;
            margin-left: 0%
        }
    }

    @media (max-width: 768px) {
        .container-fluid {
            margin-left: 0%;
        }

        .container-fluid .container-wrap {
            margin-left: 0%;
        }
    }

    @media (max-width: 576px) {
        .container-fluid {
            margin-left: 0%;
        }

        .row {
            margin-left: 0%;
        }
    }

    h1 {
                background-color: #4c0604;
                color: white;
                padding: 10px;
                width: max-content;
                border-radius: 5px;
            }


.form-card {
    text-align: left
}

</style>


<form id="msform" action="{{ route('mkbstore.tvcmeeting', $source) }}"
method="POST" enctype="multipart/form-data">
@csrf


        <input type="hidden" id="source" value="MKB" name="source">


<div class="container mt-2">


    <div class="row justify-content-center">
        <div class="col-10 col-md-10 col-lg-10 text-center p-0 mt-3 mb-2">



            <div class="card">

                <div class="row">
                    <div class="col-lg-12 margin-tb">

                        <div class="pull-right">
                            <a class="btn" style="background-color: #4c0604; color: white; padding: 10px;" href="/cmp_apk/app-release.apk">Download APK Here</a>

                        </div>
                    </div>
                </div>


                <div class="d-flex justify-content-center">
                <h1>TEHSIL VERIFICATION COMMITTEE</h1>
                </div>
                <div class="form-card">
                    <div class="row">
                        <div class="col-12" style="font-size:30px; padding:10px; color:#4c0604">
                            <h2><u>TVC Members:</u></h2>
                        </div>
                    </div>
                    <div class="row align-items-center">
                        <label class="col-12 col-md-4 fieldlabels fw-bold mb-2 mb-md-0"><b>1. Assistant Commissioner :</b></label>
                        <div class="col-8 col-md d-flex">
                            <div class="form-check form-check-inline col-md-2">
                                <input type="radio" id="Self" value="Self" name="member1" class="form-check-input" required>
                                <label class="form-check-label" for="Selfac">Self</label>
                            </div>
                            <div class="form-check form-check-inline col-md-4">
                                <input type="radio" id="Representative" value="Representative" name="member1" class="form-check-input" required>
                                <label class="form-check-label" for="Repac">Representative</label>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <label class="fieldlabels">Name:</label>
                            <input type="text" name="name1" required placeholder="Enter Name" class="form-control" />
                        </div>
                        <div class="col-md-4 mb-4">
                            <label class="fieldlabels">CNIC Number:</label>
                            <input type="number" name="cnic1" min="1000000000000" max="9999999999999" oninput="checkLength(this);" placeholder="Enter CNIC Without Dashes" class="form-control" required />
                        </div>
                        <div class="col-md-4 mb-4">
                            <label class="fieldlabels">Contact Number:</label>
                            <input type="number" name="contact1" placeholder="Enter Contact Number" oninput="checkPhoneLength(this);" class="form-control" required />
                        </div>
                    </div>

               <div class="row align-items-center">
                    <label class="col-12 col-md-4 fieldlabels fw-bold mb-2 mb-md-0"><b>2. Assistant Director (Local Government):</b></label>
                    <div class="col-8 col-md d-flex">
                        <div class="form-check form-check-inline col-md-2">
                            <input type="radio" id="Self" value="Self" name="member2" class="form-check-input" required>
                            <label class="form-check-label" for="adSelf">Self</label>
                        </div>
                        <div class="form-check form-check-inline col-md-4">
                            <input type="radio" id="Representative" value="Representative" name="member2" class="form-check-input" required>
                            <label class="form-check-label" for="adRep">Representative</label>
                        </div>
                    </div>
                </div>

                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <label class="fieldlabels">Name:</label>
                            <input type="text" name="name2" required placeholder="Enter Name" class="form-control" />
                        </div>
                        <div class="col-md-4 mb-4">
                            <label class="fieldlabels">CNIC Number:</label>
                            <input type="number" name="cnic2" min="1000000000000" max="9999999999999" oninput="checkLength(this);" placeholder="Enter CNIC Without Dashes" class="form-control" required />
                        </div>
                        <div class="col-md-4 mb-4">
                            <label class="fieldlabels">Contact Number:</label>
                            <input type="number" name="contact2" placeholder="Enter Contact Number" oninput="checkPhoneLength(this);" class="form-control" required />
                        </div>
                    </div>


                    <div class="row align-items-center">
                        <label class="col-12 col-md-4 fieldlabels fw-bold mb-2 mb-md-0"><b>3. Rep of Special Branch:</b></label>
                        <div class="col-8 col-md d-flex">
                            <div class="form-check form-check-inline col-md-2">
                                <input type="radio" id="Self" value="Self" name="member3" class="form-check-input" required>
                                <label class="form-check-label" for="sbSelf">Self</label>
                            </div>
                            <div class="form-check form-check-inline col-md-4">
                                <input type="radio" id="Representative" value="Representative" name="member3" class="form-check-input" required>
                                <label class="form-check-label" for="sbRep">Representative</label>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <label class="fieldlabels">Name:</label>
                            <input type="text" name="name3" required placeholder="Enter Name" class="form-control" />
                        </div>
                        <div class="col-md-4 mb-4">
                            <label class="fieldlabels">CNIC Number:</label>
                            <input type="number" name="cnic3" min="1000000000000" max="9999999999999" oninput="checkLength(this);" placeholder="Enter CNIC Without Dashes" class="form-control" required />
                        </div>
                        <div class="col-md-4 mb-4">
                            <label class="fieldlabels">Contact Number:</label>
                            <input type="number" name="contact3" placeholder="Enter Contact Number" oninput="checkPhoneLength(this);" class="form-control" required />
                        </div>
                    </div>


                    <div class="row align-items-center">
                        <label class="col-12 col-md-4 fieldlabels fw-bold mb-2 mb-md-0"><b>4. Assistant Director (Social Welfare):</b></label>
                        <div class="col-8 col-md d-flex">
                            <div class="form-check form-check-inline col-md-2">
                                <input type="radio" id="Yes" value="Self" name="member4" class="form-check-input" required>
                                <label class="form-check-label" for="swSelf">Self</label>
                            </div>
                            <div class="form-check form-check-inline col-md-4">
                                <input type="radio" id="No" value="Representative" name="member4" class="form-check-input" required>
                                <label class="form-check-label" for="swRep">Representative</label>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <label class="fieldlabels">Name:</label>
                            <input type="text" name="name4" required placeholder="Enter Name" class="form-control" />
                        </div>
                        <div class="col-md-4 mb-4">
                            <label class="fieldlabels">CNIC Number:</label>
                            <input type="number" name="cnic4" min="1000000000000" max="9999999999999" oninput="checkLength(this);" placeholder="Enter CNIC Without Dashes" class="form-control" required />
                        </div>
                        <div class="col-md-4 mb-4">
                            <label class="fieldlabels">Contact Number:</label>
                            <input type="number" name="contact4" placeholder="Enter Contact Number" oninput="checkPhoneLength(this);" class="form-control" required />
                        </div>
                    </div>



                    <input type="submit" name="viewApplicants" value="View Applicants" class="btn" style="background-color: #4c0604; color:white; width:20%; border-radius:10px;">
                </div>
            </div>
        </div>
    </div>
</div>
</form>

<script>
    function checkLength(input) {
      if (input.value.length > 13) {
        input.value = input.value.slice(0, 13); // Restrict to 13 digits
      }
    }

    function checkPhoneLength(input) {
      if (input.value.length > 11) {
        input.value = input.value.slice(0, 11); // Restrict to 13 digits
      }
    }

    </script>

@endsection

