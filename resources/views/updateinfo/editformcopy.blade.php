<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('') }}
        </h2>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                    <x-jet-welcome />
                    @section('content')
                    {{-- <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">

              <x-jet-nav-link href="{{ route('dashboard') }}" :active="request()->routeIs('dashboard')">
                    <i class="fas fa-wheelchair fa-3x"></i>{{ __('Home') }}
                    </x-jet-nav-link>


                </div> --}}
            </div>
            <style>
                table,
                th,
                td {
                    border: 1px solid white;
                }
            </style>
            <!-- submit <button> css -->
            <style>
                .button {
                    background-color: #4CAF50;
                    /* Green */
                    border: none;
                    color: white;
                    padding: 8px 16px;
                    text-align: center;
                    text-decoration: none;
                    display: inline-block;
                    font-size: 14px;
                    margin: 3px 1px;
                    transition-duration: 0.4s;
                    cursor: pointer;
                }

                .button1 {
                    background-color: white;
                    color: black;
                    border: 2px solid #4CAF50;
                    border-radius: 8px;
                }

                .button1:hover {
                    background-color: #383a4f;
                    color: white;
                    border-radius: 8px;
                }

                tr {
                    background-color: #383a4f;
                    color: white;
                }

                .updatebtn {
                    color: black;
                    background-color: white;
                    margin-bottom: 10px;
                }
            </style>

            <head>
                <meta charset="utf-8">
                <title>Registration Form</title>
                <!-- Mobile Specific Metas -->
                <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
                <!-- Font-->
                <link rel="stylesheet" type="text/css" href="/css/nunito-font.css">
                <link rel="stylesheet" type="text/css" href="/fonts/material-design-iconic-font/css/material-design-iconic-font.min.css">
                <!-- Main Style Css -->
                <link rel="stylesheet" href="/css/style.css" />
                <!-- Google tag (gtag.js) -->
                <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
                <script>
                    window.dataLayer = window.dataLayer || [];

                    function gtag() {
                        dataLayer.push(arguments);
                    }
                    gtag('js', new Date());
                    gtag('config', 'G-MEJMNHHFKH');
                </script>
                <style>
                    table,
                    th,
                    td {
                        border: 1px solid white;
                    }

                    #sidebar {

                        min-width: 250px;
                        max-width: 250px;

                        transition: 0.5s;
                        background: #1e4d72;


                    }

                    .sidebar .container ul {
                        list-style: none;

                    }

                    .sidebar .container ul li {
                        font-size: 20px;
                        font-weight: 600;
                        color: white;

                        padding: 15px;

                    }

                    .sidebar .container ul li a {
                        color: white;
                        text-decoration: none;

                    }

                    .sidebar .container ul li:hover {
                        background: #286899;
                    }

                    #show {
                        display: none;
                    }

                    .icon {
                        position: absolute;
                        right: 20px;
                        top: 20px;
                    }

                    #cancel {
                        display: none;
                    }

                    #dropdown a {
                        font-size: 20px;
                        font-weight: 600;
                        color: rgb(139, 134, 134);

                    }


                    @media screen and (max-width: 668px) {

                        .sidebar .container ul li {
                            font-size: 15px;
                            font-weight: 600;

                        }

                        #dropdown a {
                            font-size: 16px;
                            font-weight: 600;
                            color: rgb(139, 134, 134);

                        }

                        #cancel {
                            display: block;
                            cursor: pointer;
                        }

                        #sidebar.show {
                            margin-left: 0px;
                        }

                        #sidebar.hide {
                            margin-left: -250px;
                        }

                        #sidebar {
                            position: fixed;
                            min-height: 100vh;
                            z-index: 999;
                            margin-left: -250px;
                        }

                        #show {
                            display: block;
                        }

                        .dropbtn {
                            font-size: 15px !important;

                        }


                    }

                    .dropbtn {
                        background-color: ;
                        color: rgb(247, 247, 247);
                        font-size: 21px;
                        font-weight: 600;
                        border: none;
                        cursor: pointer;
                    }

                    .dropdown {
                        position: relative;
                        display: inline-block;
                    }

                    .dropdown-content {
                        display: none;
                        position: absolute;
                        background-color: #ffffff;
                        min-width: 230px;
                        box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
                        z-index: 1;
                    }

                    .dropdown-content a {
                        color: rgb(216, 33, 33);
                        padding: 10px 5px;
                        text-decoration: none;
                        display: block;
                    }

                    .dropdown-content a:hover {
                        background-color: lightgray;
                    }


                    .dropdown:hover .dropdown-content {
                        display: block;
                    }

                    .dropdown:hover .dropbtn {
                        background-color: ;
                    }

                    .dropbtn1 {
                        background-color: ;
                        color: rgb(247, 247, 247);
                        font-size: 21px;
                        font-weight: 600;
                        border: none;
                        cursor: pointer;
                    }

                    .dropdown1 {
                        position: relative;
                        display: inline-block;
                    }

                    .dropdown-content1 {
                        display: none;
                        position: absolute;
                        background-color: #ffffff;
                        min-width: 200px;
                        box-shadow: 0px 8px 16px 0px rgba(0, 0, 0, 0.2);
                        z-index: 1;
                    }

                    .dropdown-content1 a {
                        color: rgb(216, 33, 33);
                        padding: 10px 5px;
                        text-decoration: none;
                        display: block;
                    }

                    .dropdown-content1 a:hover {
                        background-color: lightgray;
                    }


                    .dropdown1:hover .dropdown-content1 {
                        display: block;
                    }

                    .dropdown1:hover .dropbtn {
                        background-color: ;
                    }
                </style>
            </head>

            <body>
                @if(auth()->user()->hasRole('serviceprovider'))
                @else
                <div class="sidebar" id="sidebar">

                    <div class="container">
                        <div class="icon">
                            <div class="row1 text-white" id="cancel" type="button">&#10006;</div>

                        </div>
                        <ul>
                            <br>
                            <br>
                            <li><a href="/status" class="text-left">PWD Tracking</a></li>
                            @if ($nasheman == 1)
                            <li><a href="/nashemantracking" class="text-left">Nasheman</a></li>
                            @endif


                            @foreach ($pwdpinfo_id as $pwdpid)
                            @if ($reg != null || $dist1 != '')
                            <li>
                                <div class="dropdown" style="width:210px;">
                                    <button class="dropbtn p-0 ml-n2">Update Information<i class="fa fa-caret-down ml-1 "></i></button>
                                    <div class="dropdown-content">
                                        <a style="color:gray" href="/basicInformationUpdate/{{ $pwdpid->id }}">Basic
                                            Information</a>
                                        <a class="" style="color:gray" href="/userUpdate/{{ $pwdpid->id }}">Personal Information</a>
                                        <a class="" style="color:gray" href="/educationupdate/{{ $pwdpid->id }}">Education
                                            Information </a></a>
                                        <a class="" style="color:gray" href="/experienceupdate/{{ $pwdpid->id }}">Experience
                                            Information</a>
                                        @php
                                        $assrpt = DB::select(
                                        "SELECT * FROM assessmentreports WHERE pwdpinfos_id = $pwdpid->id",
                                        );
                                        @endphp

                                        @if (strtotime($pwdpid->regdate) < strtotime('2021-10-01') && $assrpt[0]->regb != 'THQ')
                                            <a class="dropdown-item" href="/medicalupdate/{{ $pwdpid->id }}">
                                                Medical Information
                                            </a>
                                            @elseif (strtotime($pwdpid->regdate) < strtotime('2023-07-01') && $assrpt[0]->regb == 'THQ')
                                                <a class="dropdown-item" href="/medicalupdate/{{ $pwdpid->id }}">
                                                    Medical Information
                                                </a>
                                                @endif
                                    </div>
                                </div>
                            </li>
                            @endif
                            @endforeach

                            <li>
                                <a href="/requestDetails">Update Request <br> Tracking</a>
                            </li>

                            <li>
                                <div class="dropdown">
                                    <button class="dropbtn">DRTC Services <i class="fa fa-caret-down ml-2 mt-1"></i></button>
                                    <div class="dropdown-content">
                                        <a class="" style="color:gray" href="{{ route('drtc.certificate') }}">Application Form</a>
                                        <a class="" style="color:gray" href="{{ route('DrtcAAccepted') }}">Accepted Applicant</a>
                                        <a class="" style="color:gray" href="{{ route('DrtcARejected') }}">Rejected Applicant</a>
                                    </div>
                                </div>
                            </li>
                            <li><a href="/concessions">Concession</a></li>
                        </ul>
                    </div>
                </div>
                @endif



                <div class="page-content">
                    <div class="wizard-v5-content">
                        <div class="wizard-form">
                            <div class="container mt-4 mb-4" id="show">
                                <div class="row mt-n3">
                                    <div class="col-3">
                                        @if(auth()->user()->hasRole('serviceprovider'))
                                        @else
                                        <button id="SideBar" style="background:#286899;color:#fff" class="btn btn-primary" type="button">Show Side Bar</button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                            <div class="container">
                                <div class="bg-light">
                                    @if ($message = Session::get('success'))
                                    <div class="alert alert-success alert-block">
                                        <button type="button" class="close" data-dismiss="alert">×</button>
                                        <strong>{{ $message }}</strong>
                                    </div>
                                    @endif
                                    @if (count($errors) > 0)
                                    <div class="alert alert-danger">
                                        <strong>Whoops!</strong> There were some problems with your input.
                                        <ul>
                                            @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                    @endif
                                    <form class="form-register" id="form-register" action="/indexcopy/{{ $pwdpinfo->id }}" method="post" enctype="multipart/form-data">
                                        @method ('patch')
                                        <input type="hidden" name="id" value="{{ $pwdpinfo->id }}" />
                                        @csrf
                                        <div style="padding:5%;" id="form-totl">

                                            <!-- SECTION 1 -->
                                            <h2 class="mb-5" style="display:flex;justify-content:center;background:#fff;padding:10px;border-radius:5px;">
                                                <span class="">Personal Information</span>

                                            </h2>
                                            <section>

                                                {{-- Personal information --}}



                                                <div class="inner">

                                                    <div class="form-row">
                                                        <div class="form-holder">
                                                            <label for="firstname">First Name:</label>
                                                            <input type="text" placeholder="Please enter your firstname" class="form-control" id="firstname" name="firstname" autocomplete="off" onchange="firstname()" value="{{ old('firstname') ?? $pwdpinfo->firstname }}">
                                                        </div>
                                                        <div class="form-holder">
                                                            <label for="lastname">Last Name:</label>
                                                            <input type="text" placeholder="Please enter your lastname" class="form-control" id="lastname" name="lastname" autocomplete="off" value="{{ old('lastname') ?? $pwdpinfo->lastname }}">
                                                        </div>
                                                        <div class="form-control">
                                                            <label for="fathername" class="text-white">Relationship:</label>
                                                            <br>

                                                            <input type="radio" name="relationship" id="relationship" class="text-white" value="Father_Name" checked autocomplete="off" value="{{ old('relationship') ?? $pwdpinfo->relationship }}" required><span class="text-white ml-1">Father</span>
                                                            <br>
                                                            <input type="radio" name="relationship" id="relationship" value="Spouse_Name" autocomplete="off" required value="{{ old('relationship') ?? $pwdpinfo->relationship }}"><span class="text-white ml-1">Spouse</span>
                                                        </div>

                                                        <div class="form-holder">
                                                            @if ($pwdpinfo->relationship == 'Father_Name')
                                                            <label for="spousename"> Father_Name:</label>
                                                            @elseif ($pwdpinfo->relationship == 'Spouse_Name')
                                                            <label for="spousename"> Spouse_Name:</label>
                                                            @endif

                                                            <input type="text" placeholder="Please enter your spousename" class="form-control" id="father_spouse_name" name="father_spouse_name" autocomplete="off" value="{{ old('father_spouse_name') ?? $pwdpinfo->father_spouse_name }}">
                                                        </div>
                                                    </div>
                                                    <div class="form-row">
                                                        <div id="radio">
                                                            <label for="gender">Gender:</label>
                                                            <input type="radio" id="gender" name="gender" value="Male" <?php if ($pwdpinfo->gender == 'male') {
                                                                                                                            echo 'checked';
                                                                                                                        } ?> autocomplete="off" value="{{ old('male') ?? $pwdpinfo->male }}"> Male
                                                            <input type="radio" id="gender" name="gender" <?php if ($pwdpinfo->gender == 'female') {
                                                                                                                echo 'checked ';
                                                                                                            } ?> value="Female" autocomplete="off" value="{{ old('female') ?? $pwdpinfo->female }}">
                                                            Female
                                                            <input type="radio" id="gender" name="gender" <?php if ($pwdpinfo->gender == 'transgender') {
                                                                                                                echo 'checked ';
                                                                                                            } ?>value="Transgender" autocomplete="off" value="{{ old('transgender') ?? $pwdpinfo->transgender }}">Transgender
                                                        </div>
                                                    </div>
                                                    <?php
                                                    $ucrms = Auth()->user()->crms;
                                                    $ucnic = Auth()->user()->cnic;

                                                    ?>

                                                    <div class="form-row form-row-date">
                                                        <div class="form-holder form-holder-2">
                                                            <label for="cnic" class="special-label">CNIC:</label>
                                                            <input type="text" id="cnic" data-inputmask="'mask': '99999-9999999-9'" placeholder="XXXXXXXXXXXXX" name="cnic" autocomplete="off" value="{{ old('cnic') ?? $ucnic }}">
                                                        </div>
                                                    </div>

                                                    {{-- <div class="form-row form-row-date">
<div class="form-holder form-holder-2">
<label for="cnic" class="special-label">CRMS:</label>
<input type="text" id="crms" data-inputmask="'mask': '99999-9999999-9'"  placeholder="XXXXXXXXXXXXX"  name="crms" autocomplete="off" value="{{old('crms') ?? $ucrms}}" >
                                                </div>
                                        </div> --}}

                                        <div class="form-row">
                                            <div class="form-holder">
                                                <label for="agegroup" class="special-label">Age
                                                    Group:</label>
                                                <select type="text" name="agegroup" id="agegroup" class="form-control" autocomplete="off" value="{{ old('agegroup') ?? $pwdpinfo->agegroup }}">
                                                    <option value="" selected disabled>Please
                                                        Select your Age</option>
                                                    <option {{ $pwdpinfo->agegroup == '0-5' ? 'selected' : '' }} value="0-5">0-5</option>
                                                    <option {{ $pwdpinfo->agegroup == '6-10' ? 'selected' : '' }} value="6-10">6-10</option>
                                                    <option {{ $pwdpinfo->agegroup == '11-15' ? 'selected' : '' }} value="11-15">11-15</option>
                                                    <option {{ $pwdpinfo->agegroup == '16-20' ? 'selected' : '' }} value="16-20">16-20</option>
                                                    <option {{ $pwdpinfo->agegroup == '21-25' ? 'selected' : '' }} value="21-25">21-25</option>
                                                    <option {{ $pwdpinfo->agegroup == '26-30' ? 'selected' : '' }} value="26-30">26-30</option>
                                                    <option {{ $pwdpinfo->agegroup == '31-35' ? 'selected' : '' }} value="31-35">31-35</option>
                                                    <option {{ $pwdpinfo->agegroup == '36-40' ? 'selected' : '' }} value="36-40">36-40</option>
                                                    <option {{ $pwdpinfo->agegroup == '41-45' ? 'selected' : '' }} value="41-45">41-45</option>
                                                    <option {{ $pwdpinfo->agegroup == '46-50' ? 'selected' : '' }} value="46-50">46-50</option>
                                                    <option {{ $pwdpinfo->agegroup == '51-55' ? 'selected' : '' }} value="51-55">51-55</option>
                                                    <option {{ $pwdpinfo->agegroup == '56-60' ? 'selected' : '' }} value="56-60">56-60</option>
                                                    <option {{ $pwdpinfo->agegroup == '61-65' ? 'selected' : '' }} value="61-65">61-65</option>
                                                    <option {{ $pwdpinfo->agegroup == '66-70' ? 'selected' : '' }} value="66-70">66-70</option>
                                                    <option {{ $pwdpinfo->agegroup == '71-75' ? 'selected' : '' }} value="71-75">71-75</option>
                                                    <option {{ $pwdpinfo->agegroup == '76-100' ? 'selected' : '' }} value="76-100">76-100</option>
                                                    <option {{ $pwdpinfo->agegroup == '101-120' ? 'selected' : '' }} value="101-120">101-120</option>
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-holder">
                                            <label style="color: white;" for="dob">Date of
                                                Birth:</label>
                                            <input type="date" placeholder="select date" class="form-control" id="dob" name="dob" autocomplete="off" value="{{ old('dob') ?? $pwdpinfo->dob }}">
                                        </div>

                                        <div class="form-row">
                                            <div class="form-holder form-holder-2">
                                                <label for="ppaddress">Permanent Address:</label>
                                                <input type="text" placeholder="house no, street, city" class="form-control" id="paddress" name="paddress" autocomplete="off" value="{{ old('paddress') ?? $pwdpinfo->paddress }}">
                                                <span><i class="zmdi zmdi-pin"></i></span>
                                            </div>
                                        </div>




                                        <script>
                                            document.getElementById('qualification').addEventListener('change', (e) => {
                                                alert(
                                                    "After Changing your Qualification, you must have to upload your Qualification Documents. Otherwise request  will be rejected.");
                                            })
                                        </script>
                                        <div class="form-row">
                                            <div class="form-holder form-holder-2">
                                                <label for="maritalstatus" class="special-label">Marital Status:</label>
                                                <select name="maritalstatus" id="maritalstatus" class="form-control" autocomplete="off" value="{{ old('maritalstatus') ?? $pwdpinfo->maritalstatus }}">
                                                    <option selected disabled>Please Select any option
                                                    </option>
                                                    <option {{ $pwdpinfo->maritalstatus == 'Single' ? 'selected' : '' }} value="Single">Single</option>
                                                    <option {{ $pwdpinfo->maritalstatus == 'Married' ? 'selected' : '' }} value="Married">Married</option>
                                                    <option {{ $pwdpinfo->maritalstatus == 'Widow' ? 'selected' : '' }} value="Widow">Widow</option>
                                                    <option {{ $pwdpinfo->maritalstatus == 'Divorced' ? 'selected' : '' }} value="Divorced">Divorced</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-holder form-holder-2">
                                                <label for="depfamily" class="special-label">No. of
                                                    dependent family:</label>
                                                <select name="depfamily" id="depfamily" class="form-control" autocomplete="off" value="{{ old('depfamily') ?? $pwdpinfo->depfamily }}">
                                                    <option disabled>Please Select any option</option>
                                                    <option {{ $pwdpinfo->depfamily == '0' ? 'selected' : '' }} value="0">0</option>
                                                    <option {{ $pwdpinfo->depfamily == '1' ? 'selected' : '' }} value="1">1</option>
                                                    <option {{ $pwdpinfo->depfamily == '2' ? 'selected' : '' }} value="2">2</option>
                                                    <option {{ $pwdpinfo->depfamily == '3' ? 'selected' : '' }} value="3">3</option>
                                                    <option {{ $pwdpinfo->depfamily == '4' ? 'selected' : '' }} value="4">4</option>
                                                    <option {{ $pwdpinfo->depfamily == '5' ? 'selected' : '' }} value="5">5</option>
                                                    <option {{ $pwdpinfo->depfamily == '6' ? 'selected' : '' }} value="6">6</option>
                                                    <option {{ $pwdpinfo->depfamily == '7' ? 'selected' : '' }} value="7">7</option>
                                                    <option {{ $pwdpinfo->depfamily == '8' ? 'selected' : '' }} value="8">8</option>
                                                    <option {{ $pwdpinfo->depfamily == '9' ? 'selected' : '' }} value="9">9</option>
                                                    <option {{ $pwdpinfo->depfamily == '10' ? 'selected' : '' }} value="10">10</option>

                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-holder form-holder-2">
                                                <label for="religion" class="special-label">Religion:</label>
                                                <select name="religion" id="religion" class="form-control" autocomplete="off" value="{{ old('religion') ?? $pwdpinfo->religion }}">
                                                    <option disabled>Please Select any option</option>
                                                    <option {{ $pwdpinfo->religion == 'Muslim' ? 'selected' : '' }} value="Muslim">Muslim</option>
                                                    <option {{ $pwdpinfo->religion == 'Non-Muslim' ? 'selected' : '' }} value="Non-Muslim">Non-Muslim</option>
                                                    <option {{ $pwdpinfo->religion == 'Christian' ? 'selected' : '' }} value="Christian">Christian</option>
                                                </select>
                                            </div>
                                        </div>
                                        {{-- <div class="form-row">
<div class="form-holder form-holder-2">
<label  for="typeofd" >Type of Disability:</label>
<select  name="typeofd" id="typeofd" class="form-control" autocomplete="off" value="{{old('typeofd') ?? $pwdpinfo->typeofd}}">
                                        <option {{ ($pwdpinfo->typeofd) == 'Select any option' ? 'selected' : '' }} value="Select any option" selected>Select the Type</option>
                                        <option {{ ($pwdpinfo->typeofd) == 'Vision Impairment' ? 'selected' : '' }} value="Vision Impairment">Vision Impairment</option>
                                        <option {{ ($pwdpinfo->typeofd) == 'Deaf or Dard of Hearing' ? 'selected' : '' }} value="Deaf or Dard of Hearing">Deaf or Dard of Hearing</option>
                                        <option {{ ($pwdpinfo->typeofd) == 'ental Health Conditions' ? 'selected' : '' }} value="ental Health Conditions">Mental Health Conditions</option>
                                        <option {{ ($pwdpinfo->typeofd) == 'Intellectual Disability' ? 'selected' : '' }} value="Intellectual Disability">Intellectual Disability</option>
                                        <option {{ ($pwdpinfo->typeofd) == 'Acquired Brain Injury' ? 'selected' : '' }} value="Acquired Brain Injury">Acquired Brain Injury</option>
                                        <option {{ ($pwdpinfo->typeofd) == 'Autism Spectrum Disorder' ? 'selected' : '' }} value="Autism Spectrum Disorder">Autism Spectrum Disorder</option>
                                        <option {{ ($pwdpinfo->typeofd) == 'Physical Disability' ? 'selected' : '' }} value="Physical Disability">Physical Disability</option>
                                        <option {{ ($pwdpinfo->typeofd) == 'None' ? 'selected' : '' }} value="None">None</option>
                                        </select>
                                </div>
                            </div> --}}








                            <div class="form-row">
                                <div class="form-holder form-holder-2">
                                    <label for="nationality">Nationality:</label>
                                    <select for="nationality" name="nationality" id="nationality" class="form-control" autocomplete="off" value="{{ old('nationality') ?? $pwdpinfo->nationality }}">
                                        <option disabled>Select any option</option>
                                        <option {{ $pwdpinfo->nationality == 'Pakistani' ? 'selected' : '' }} value="Pakistani">Pakistani</option>
                                        <option {{ $pwdpinfo->nationality == 'Double Pakistani and Other' ? 'selected' : '' }} value="Double Pakistani and Other">Double
                                            Pakistani and Other
                                        </option>

                                    </select>
                                </div>
                            </div>
                            <div class="form_row" id="changed">


                            </div>

                            <div class="form-row">
                                <div class="form-holder">
                                    <label for="regdate">Registration Date:</label>
                                    <input type="date" placeholder="select date" class="form-control" id="regdate" name="regdate" autocomplete="off" value="{{ old('regdate') ?? $pwdpinfo->regdate }}">
                                </div>

                            </div>

                            <div class="form-check col-md-5">
                                <label for="orderType " class="text-white">CNIC /
                                    B-FORM</label>&emsp;&emsp;
                                <input class="form-check-input" type="radio" id="check1" value="cnic" name="cnic/bform/bcertificate" onchange="yesorno(this);" required>
                                <label class="form-check-label text-white" for="Order Type">
                                    CNIC
                                </label>&emsp;&emsp;
                                <input class="form-check-input" type="radio" value="Bform" name="cnic/bform/bcertificate" id="check1" onchange="yesorno(this);" required>
                                <label class="form-check-label text-white" for="Order Type">
                                    B-FORM
                                </label>


                            </div>
                            <div class="form-row " style="margin-top:10px;display:block;" id="cnicfd">

                            </div>
                            <div class="form-row" style="display:block;" id="cnicfd">

                            </div>
                            <div class="form-row mt-5" style="display:block;" id="bform">

                            </div>
                            <div class="form-row mt-5" style="display:block;" id="CRMS1">

                            </div>


                            </section>



                            <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha256-4+XzXVhsDmqanXGHaHvgh1gMQKX40OUvDEBTu8JcmNs=" crossorigin="anonymous"></script>
                            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.6.0/dist/umd/popper.min.js" integrity="sha384-KsvD1yqQ1/1+IA7gi3P0tyJcT3vR+NdBTt13hSJ2lnve8agRGXTTyNaBYmCR/Nwi" crossorigin="anonymous">
                            </script>
                            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.min.js" integrity="sha384-nsg8ua9HAw1y0W1btsyWgBklPnCUAFLuTMS2G72MMONqmOymq585AcH49TLBQObG" crossorigin="anonymous">
                            </script>
                            <script>
                                // var crms = document.getElementById('crms');
                                // crms.addEventListener("change",(e)=>{
                                //     console.log(crms.value);
                                // });
                                var a = document.querySelectorAll('#cnicfd');

                                var b = document.getElementById('bform');
                                var c = document.getElementById('CRMS1');
                                var value = document.querySelectorAll('#check1');
                                // console.log(value);
                                function yesorno(that) {
                                    if (that.value == 'cnic') {
                                        a[0].style.display = 'block';
                                        a[1].style.display = 'block';
                                        b.style.display = 'none';
                                        c.style.display = 'none';
                                        document.querySelectorAll('#cnicfd')[0].innerHTML = `
    <label for="cnincf" class="text-white ml-3">CNIC FRONT SIDE</label>
    <input type="file" name="imagecnicf" id="imagecnicf" class="form-holder text-white" required accept=".png,.jpg,.jpeg,.pdf" onchange="validateFile(event, this)">
`;;
                                        document.querySelectorAll('#cnicfd')[1].innerHTML = `<label for="cnincf " class="text-white ml-3">CNIC BACK SIDE</label>
    <input type="file" name="imagecnicb" id="imagecnicb" class="form-holder text-white" required onchange="validateFile(event, this)" accept=".png,.jpg,.jpeg,.pdf">`
                                        document.querySelector('#Bform').innerHTML = '';
                                        // document.querySelector('#crms').innerHTML = '' ;
                                    } else if (that.value == 'Bform') {
                                        b.style.display = 'block';
                                        a[0].style.display = 'none';
                                        a[1].style.display = 'none';
                                        c.style.display = 'none';
                                        // document.querySelector('#crms').innerHTML = '' ;
                                        document.querySelectorAll('#cnicfd')[0].innerHTML = '';
                                        document.querySelectorAll('#cnicfd')[1].innerHTML = '';
                                        document.querySelector('#bform').innerHTML = `<label for="bform text-white" class="text-white ml-3  ">B-FORM</label>
    <input type="file" name="Bform" id="Bform" class="form-holder form-control text-white" required onchange="validateFile(event, this)" accept=".png,.jpg,.jpeg,.pdf">`
                                    }
                                    // else {
                                    //   c.style.display = 'block';
                                    //   a[0].style.display = 'none';
                                    //   a[1].style.display = 'none';
                                    //   b.style.display = 'none';
                                    //   document.querySelector('#bform').innerHTML = '' ;
                                    //   document.querySelectorAll('#cnicfd')[0].innerHTML = '';
                                    //   document.querySelectorAll('#cnicfd')[1].innerHTML = '';
                                    //   document.getElementById('CRMS1').innerHTML = `<label for="bform text-white" class="text-white ml-3  ">CRMS</label>
                                    // <input type="file" name="CRMS" id="CRMS" class="form-holder form-control text-white" required>`;
                                    // }
                                }
                            </script>
                            <script>
                                function previewFile(input) {
                                    var file = $("input[type=file]").get(0).files[0];
                                    if (file) {
                                        var render = new FileReader();
                                        render.onload = function() {
                                            $('#previewImg').attr("src", render.result);
                                        }
                                        render.readAsDataURL(file);
                                    }
                                }
                            </script>

                            <script>
                                function validateFile(event, fileInput) {
                                    //const fileInput = document.getElementById(fileId);
                                    const file = fileInput.files[0];

                                    if (file) {
                                        const fileType = file.type;
                                        const validTypes = ['image/png', 'image/jpeg', 'image/jpg', 'application/pdf'];
                                        if (!validTypes.includes(fileType)) {
                                            alert('Invalid file type. Only PDF, JPEG, JPG, and PNG are allowed.');
                                            event.preventDefault();
                                            fileInput.value = '';
                                            return false;
                                        }
                                    }

                                    return true;
                                }
                            </script>


                            <!-- SECTION 3 -->
                            {{-- <h2>

</h2>
<section>
<div class="inner">


<div class="form-row1">

<div class="panel panel-header">
<div class="panel panel-footer" >


<h6 style="text-align:center; color: white;"><span class="badge badge-light">Job Experience Detail</span></h6>

<div class="col-md-15" style="margin-left: -15px">

<div class="table-responsive">

<table id="test-table1" class="table table-condensed">

<thead>

<tr>

<th>Name of Institute</th>
<th>Job Type</th>
<th>Designation</th>
<th>Post Held From:</th>
<th>Post Held To:</th>
<th>Delete:</th>
</tr>

</thead>

<tbody id="test-body1">
@foreach ($pwdpinfo->pwdpjobs as $pwdjob)
<tr id="row1">
                                                     <input type="hidden" name='mainj_id[]'  value="{{$pwdjob->id}}" >
                            <td>

                                <input style="color: black" id="companyname" name='companyname[]' value="{{old('companyname') ?? $pwdjob->companyname}}" type='text' class='form-control' />

                            </td>

                            <td>

                                <input style="color: black" id="jobtype" name='jobtype[]' value="{{old('jobtype') ?? $pwdjob->jobtype}}" type='text' class='form-control input-md' />

                            </td>

                            <td>

                                <input style="color: black" id="designation" name='designation[]' value="{{old('designation') ?? $pwdjob->designation}}" type='text' class='form-control input-md' />

                            </td>

                            <td>

                                <input style="color: black" id="jobfrom" name='jobfrom[]' value="{{old('jobfrom') ?? $pwdjob->jobfrom}}" type='text' class='form-control input-md' />

                            </td>

                            <td>

                                <input style="color: black" id="jobto" name='jobto[]' value="{{old('jobto') ?? $pwdjob->jobto}}" type='text' class='form-control input-md' />

                            </td>
                            <td style="color:black">

                                <input style="color: black" class='delete-row1 btn btn-default' type='button' value='Delete' />

                            </td>

                            </tr>
                            @endforeach
                            </tbody>

                            </table>


                            <input id='add-row1' class="button button1" type='button' value='Add More Experience' />

                        </div>

                    </div>
                    @foreach ($pwdpjob2s as $pwdpjob)

                    <div class="form-row">
                        <div class="form-holder form-holder-2">

                            <label for="experience">Experience(Number of years):</label>

                            <input type="text" placeholder="Please enter experience in years" class="form-control input-step-2" id="experience" name="experience" aria-describedby="choicesHelp" autocomplete="off" value="{{old('pwdpjob2s.experience') ?? $pwdpjob->experience}}">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-holder form-holder-2">
                            <label for="achivements">Achivements:</label>
                            <input type="text" placeholder="Please enter detail of Achivements" class="form-control input-step-2" id="achivements" name="achivements" aria-describedby="choicesHelp" autocomplete="off" value="{{old('pwdpjob2s.achivements') ?? $pwdpjob->achivements}}">
                        </div>
                    </div>
                    <div class="form-row">
                        <div class="form-holder form-holder-2">
                            <label for="suitablejob">Job for which you consider yourself fit:</label>
                            <input type="text" placeholder="Job name for which you consider yourself fit" class="form-control input-step-2" id="suitablejob" name="suitablejob" aria-describedby="choicesHelp" autocomplete="off" value="{{old('pwdpjob2s.suitablejob') ?? $pwdpjob->suitablejob}}">
                        </div>

                    </div>
                    @endforeach


                </div>
                </section> --}}

                {{-- <h2>

</h2>
<section>
@foreach ($pwdpinfo->pwdpfiles as $pwdfile)
<div class="form-row">

<div class="form-holder">
<label style="color: white;">Choose CNIC front side</label>
</div>
</div>
<div class="form-row">
<div class="form-holder">
<input style="color: white;" type="file" id="imagecnicf" name="imagecnicf" class="form-control" onchange="previewFile(this); validateFile(event, this)" accept=".png,.jpg,.jpeg,.pdf"/>
</div>
</div>
<div class="form-row">
<div class="form-holder">
<img id="previewImgcf" alt="profile image" src="{{asset('/uploadfiles/cnic/'.$pwdfile->imagecnicf)}}" style="max-width: 130px; margin-top: 20px;" />
        </div>
        </div>
        <div class="form-row">

            <div class="form-holder">
                <label style="color: white;">Choose CNIC back side</label>
            </div>
        </div>
        <div class="form-row">
            <div class="form-holder">
                <input style="color: white;" type="file" id="imagecnicb" name="imagecnicb" class="form-control" onchange="previewFile(this); validateFile(event, this)" accept=".png,.jpg,.jpeg,.pdf" />
            </div>
        </div>
        <div class="form-row">
            <div class="form-holder">
                <img id="previewImgcb" alt="profile image" src="{{asset('/uploadfiles/cnic/'.$pwdfile->imagecnicb)}}" style="max-width: 130px; margin-top: 20px;" />
            </div>
        </div>

        <body style="background: #fff;">
            <div class="container">
                <div class="row">

                    <h4 style="color: #fff;">Please Upload All Degrees/ Diploma/ Educational Certificates</h4>

                    <input style="color: white;" type="file" id="degreefile" name="degreefile" onchange="validateFile(event, this)" accept=".png,.jpg,.jpeg,.pdf">
                    <p><img src="{{asset('/uploadfiles/education/'.$pwdfile->degreefile)}}" alt="{{$pwdfile->degreefile}}" style="max-width:100px;" /></p>
                    <h4 style="color: #fff;">Please Upload B-Form</h4>

                    <input style="color: white;" type="file" id="certifile" name="certifile" onchange="validateFile(event, this)" accept=".png,.jpg,.jpeg,.pdf">
                    <p><img src="{{asset('/uploadfiles/bform/'.$pwdfile->certifile)}}" alt="{{$pwdfile->certifile}}" style="max-width:100px;" /></p>
                    <h4 style="color: #fff;">Please Upload All Experience letter / Certificates</h4>

                    <input style="color: white;" type="file" id="expfile" name="expfile" onchange="validateFile(event, this)" accept=".png,.jpg,.jpeg,.pdf">
                    <p><img src="{{asset('/uploadfiles/experience/'.$pwdfile->expfile)}}" alt="{{$pwdfile->expfile}}" style="max-width:100px;" /></p>
                </div>
            </div>
            </div>
            </div>
            @endforeach
            </section> --}}
            </div>




            <button type="submit" style="border-radius: 10px;" class="updatebtn btn btn-primary vertical-center mx-auto">Request for
                Data Updation</button>
            </div>
            </form>
            </div>

            </div>

            </div>


            </div>
            {{-- </form> --}}

            </div>

            </div>

            </div>

            <script src="/js/jquery-3.3.1.min.js"></script>
            <script src="/js/jquery.steps.js"></script>
            <script src="/js/main.js"></script>
            <script>
                var changings = [];
                $(function() {
                    $('.form-register :input').change(function(e) {

                        $('#changed').append(
                            $('<input>', {
                                type: 'hidden',
                                name: "changings[" + $(e.target).attr('id') + "]",
                                val: $(e.target).val()
                            })
                        );


                    });


                });
            </script>
        </body>

        </html>
        <script>
            function loadPreview(input, id) {
                id = id || '#preview_img';
                if (input.files && input.files[0]) {
                    var reader = new FileReader();

                    reader.onload = function(e) {
                        $(id)
                            .attr('src', e.target.result)
                            .width(200)
                            .height(150);
                    };

                    reader.readAsDataURL(input.files[0]);
                }
            }
        </script>
        <script>
            function loadPreview(input, id) {
                id = id || '#preview_imgcf';
                if (input.files && input.files[0]) {
                    var reader = new FileReader();

                    reader.onload = function(e) {
                        $(id)
                            .attr('src', e.target.result)
                            .width(200)
                            .height(150);
                    };

                    reader.readAsDataURL(input.files[0]);
                }
            }
        </script>
        <script>
            function loadPreview(input, id) {
                id = id || '#preview_imgcb';
                if (input.files && input.files[0]) {
                    var reader = new FileReader();

                    reader.onload = function(e) {
                        $(id)
                            .attr('src', e.target.result)
                            .width(200)
                            .height(150);
                    };

                    reader.readAsDataURL(input.files[0]);
                }
            }
        </script>
        {{-- education table script --}}
        <script>
            // Add row

            var row = 1;

            $(document).on("click", "#add-row0", function bac() {

                var new_row = '<tr id="row' + row + '"><td><select style="color:black;width:350px;"  name="uniname[]' +
                    row +
                    '" type="text" class="form-control" required><option value="">Select Name of Board/Institute</option>@foreach (App\Models\Uniname::all() as $key => $value)<option value="{{ $value->id }}">{{ $value->name }}</option>@endforeach</select></td><td><select style="color:black" name="degreename[]' +
                    row +
                    '" type="text" class="form-control" required><option value="">Select Degree Name</option>@foreach (App\Models\Degreename::all() as $key => $value)<option value="{{ $value->id }}">{{ $value->name }}</option>@endforeach</select></td><td><select  style="color:black" name="majorsub[]' +
                    row +
                    '" type="text" class="form-control" required><option value="">Select Major Subjects</option>@foreach (App\Models\Majorsub::all() as $key => $value)<option value="{{ $value->id }}">{{ $value->name }}</option>@endforeach</select></td><td><select style="color:black" name="grade[]' +
                    row +
                    '" type="text" class="form-control" required><option value="">Select Grade</option>@foreach (App\Models\Grade::all() as $key => $value)<option value="{{ $value->id }}">{{ $value->name }}</option>@endforeach</select></td><td><input style="color:black;width:180px" name="passingyear[]' +
                    row +
                    '" type="date" class="form-control" required/></td><td><input class="delete-row0 btn btn-primary" style="width: 100%;color:black" type="button" value="Delete" /></td></tr>';
                $('#test-body').append(new_row);


                row++;

                return false;

            });






            // Remove criterion

            $(document).on("click", ".delete-row0", function() {

                //  alert("deleting row#"+row);

                if (row0 > 1) {

                    $(this).closest('tr').remove();

                    row0--;

                }

                return false;

            });
        </script>
        {{-- Job table script --}}
        <script>
            // Add row

            var row1 = 1;

            $(document).on("click", "#add-row1", function abc() {

                var new_row1 = '<tr id="row1' + row1 + '"><td><input style="color:black" name="companyname[]' + row1 +
                    '" type="text" class="form-control" /></td><td><input style="color:black" name="jobtype[]' + row1 +
                    '" type="text" class="form-control" /></td><td><input style="color:black" name="designation[]' +
                    row1 +
                    '" type="text" class="form-control" /></td><td><input  style="color:black"  name="jobfrom[]' +
                    row1 +
                    '" type="text" class="form-control" /></td><td><input style="color:black" name="jobto[]' + row1 +
                    '" type="text" class="form-control" /></td><td><input  style="color:black" class="delete-row1 btn btn-default" type="button" value="Delete" /></td></tr>';



                $('#test-body1').append(new_row1);

                row1++;

                return false;

            });



            // Remove criterion

            $(document).on("click", ".delete-row1", function abc() {

                //  alert("deleting row#"+row);

                if (row1 > 1) {

                    $(this).closest('tr').remove();

                    row1--;

                }

                return false;

            });
        </script>
        <script>
            const sidebar = document.getElementById('sidebar');
            const SideBar = document.getElementById('SideBar');
            const cancel = document.getElementById('cancel');

            SideBar.addEventListener("click", myFunction)

            function myFunction() {
                console.log('clicked')
                sidebar.classList.remove('hide');
                sidebar.classList.add('show');
            }
            cancel.addEventListener('click', abc)

            function abc() {
                console.log('cancel button is clicked')

                sidebar.classList.remove('show');
                sidebar.classList.add('hide');
            }
        </script>
        @csrf
        @endsection
        </div>

        </div>
        </div>




</x-app-layout>