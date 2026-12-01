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

                    <head>

                        <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css'>

                        <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-beta/css/bootstrap.min.css'>

                        <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.4.1/css/mdb.min.css'>
                        <link rel="stylesheet" href="/css/style1.css">


                        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
                        <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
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

                    </head>


                    <header style="background-color:#2d3748;;  padding : 5px;">


                        <nav aria-label="breadcrumb" class="main-breadcrumb">


                        </nav>
                        <!-- registration <button> css -->
                        <style>
                            .button {
                                border: none;
                                color: white;
                                padding: 5px 10px;
                                text-align: center;
                                text-decoration: none;
                                display: inline-block;
                                font-size: 14px;
                                margin: 2px 1.5px;
                                transition-duration: 0.4s;
                                cursor: pointer;
                            }
                        </style>
                        <!-- <button> registration css -->
                    </header>
                    <?php

                    $i = 1;

                    ?>

                    @if (session('status'))
                    <div class="row">
                        <div class="col-md-12">
                            <div class="alert alert-block" style="background:rgb(131, 35, 35);">
                                <button type="button" class="close" data-dismiss="alert"></button>
                                <strong>{{ session('status') }}</strong>
                            </div>
                        </div>
                    </div>
                    @endif



                    <form class="form-register" id="form-register" action="{{ route('saveOldCertiData') }}" method="post" enctype="multipart/form-data">
                        @csrf

                        <div class="container-fluid">
                            <div class="card mb-4">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-8">
                                            <img id="image-preview" src="" alt="Old Certificate" width="500">
                                            @auth
                                            <input type="hidden" value="{{auth()->user()->province}}" class="form-control" id="province" name="province">
                                            <input type="hidden" value="{{auth()->user()->district}}" class="form-control" id="district" name="district">
                                            <input type="hidden" value="{{auth()->user()->board}}" class="form-control" id="board" name="board">
                                            <input type="hidden" name="roles" value="user">
                                            @endauth
                                        </div>

                                        <div class="col-md-4" style="border: 1px solid black">

                                            <h4 class="pt-3 pb-4 text-center font-bold font-up danger-text">Old
                                                Certificates </h4>
                                            @if ($errors->any())
                                            <div class="alert alert-danger">
                                                <h4>{{ $errors->first() }}</h4>
                                            </div>
                                            @endif
                                            <div class="table">
                                                <div class="row">
                                                    <div class="col-md-8" style="padding-top:4px;">
                                                        <label for="image">Upload Certificate:</label>
                                                        <input type="file" id="image" name="image" accept="image/*" onchange="validateFile(event, this)">
                                                        {{-- <a href="" target="_blank" id="certi">View Uploaded Certificate</a> --}}
                                                    </div>
                                                </div>

                                                <div class="row mt-2">
                                                    <div class="col-2 content-center">
                                                        <p>PCRDP</p>
                                                    </div>
                                                    <div class="col-2">
                                                        <select required class="form-control" id="regdt" name="regdt">
                                                            @foreach (App\Models\Regdt::all() as $key => $value)
                                                            <option value="{{ $value->name }}" {{ isset($pwdpinfo[0]->regdt) && $pwdpinfo[0]->regdt == $value->name ? 'selected' : '' }}>
                                                                {{ $value->name }}
                                                            </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-2">
                                                        <select required class="form-control" id="regd" name="regd">
                                                            @foreach (App\Models\Regd::all() as $key => $value)
                                                            <option value="{{ $value->name }}" {{ isset($pwdpinfo[0]->regd) && $pwdpinfo[0]->regd == $value->name ? 'selected' : '' }}>
                                                                {{ $value->name }}
                                                            </option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-2">
                                                        <select required class="form-control" id="regb" name="regb">
                                                            @foreach (App\Models\Regb::all() as $key => $value)
                                                            <option value="{{ $value->name }}" {{ isset($pwdpinfo[0]->regb) && $pwdpinfo[0]->regb == $value->name ? 'selected' : '' }}>
                                                                {{ $value->name }}
                                                            </option>
                                                            @endforeach

                                                        </select>
                                                    </div>

                                                    <div class="col-2 content-center">-PB-</div>
                                                    <div class="col-2 content-center">
                                                        <input required type="text" placeholder="Reg No." value="{{ $pwdpinfo->regn ?? '' }}" class="form-control" id="regn" name="regn" style="height:5px;" pattern="^\d{1,5}(-\d{0,4})?$">
                                                        {{-- <input required type="text" placeholder="Reg No."
                                                                value="" class="form-control" id="regn"
                                                                name="regn" style="height:5px;"
                                                                pattern="^\d{1,5}(-\d{0,4})?$"> --}}

                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="switch-field col-md-12">
                                                        <input type="radio" id="switch_left" name="switch_2" checked value="yes" onclick="myFunction()" />
                                                        <label for="switch_left">CNIC</label>
                                                        <input type="radio" id="switch_right" name="switch_2" value="no" onclick="myFunction()" />
                                                        <label for="switch_right">CRMS</label>
                                                    </div>

                                                    <div id="CNIC" class="form-group col-md-12 mb-0">
                                                        <small class="form-text text-muted">Please Enter Your CNIC Number for Verification.</small>
                                                        <div class="row ml-1">
                                                            <div class="col-6 d-flex flex-row">
                                                                <label for="cnic" class="mb-0">CNIC Number</label>
                                                                <input type="number" maxlength="13" placeholder="CNIC Number" class="form-control" id="cnic" name="cnic" value="{{ $pwdpinfo->cnic ?? '' }}">
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div id="CRMS" class="form-group col-md-12 mb-0" style="display: none;">
                                                        <small class="form-text text-muted">Please Enter Your Birth Certificate Number for Verification.</small>
                                                        <div class="row ml-1">
                                                            <div class="col-6 d-flex flex-row">
                                                                <label for="crms" class="mb-0">CRMS Number</label>
                                                                <input type="text" maxlength="14" placeholder="CRMS Number" class="form-control" id="crms" name="crms" value="{{ $pwdpinfo->crms ?? '' }}" pattern="[a-zA-Z0-9]*">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <script type="text/javascript">
                                                    function myFunction() {
                                                        var radioL = document.getElementById("switch_left");
                                                        var radioR = document.getElementById("switch_right");
                                                        var cnic = document.getElementById("CNIC");
                                                        var crms = document.getElementById("CRMS");

                                                        if (radioL.checked) {
                                                            cnic.style.display = "block";
                                                            crms.style.display = "none";
                                                        } else if (radioR.checked) {
                                                            cnic.style.display = "none";
                                                            crms.style.display = "block";
                                                        }
                                                    }

                                                    // Call the function to set the initial state
                                                    window.onload = myFunction;
                                                </script>

                                                <div class="row">
                                                    <input type="hidden" name="profilepic" id="profilepic1">
                                                    <div class="col-md-8" style="padding-top:4px;">
                                                        <label for="profilepic">Upload Profile Picture:</label>

                                                        <input type="file" name="profilepic" accept="image/*" onchange="validateFile(event, this)">
                                                        <a href="" target="_blank" style="display: none;" id="img">View Uploaded Image</a>
                                                    </div>
                                                </div>

                                                {{-- @if ($errors->any())
                                                        <h4>{{ $errors->first() }}</h4>
                                                @endif --}}

                                                <div class="row content-center mt-3">
                                                    <div class="col-md-3 content-center">Certificate Date:</div>
                                                    <input type="date" id="regdate" value="{{ $pwdpinfo->regdate ?? '' }}" name="regdate" placeholder="Date" style="width:150px;" max="{{ \Carbon\Carbon::now()->toDateString() }}">
                                                </div>

                                                {{-- <div class = "row mt-2 content-center">
                                                        <div class = "col-md-2 content-center">Phone:</div>
                                                        <input type="text" maxlength="11" pattern="[0-9]{11}" placeholder="Start with '0' without space/dash (03xxxxxxxxx)" id="phone" required name="phone" 
                                                        autocomplete="off" value="{{ $pwdpinfo->phone ?? '' }}" style="width:300px;">
                                            </div> --}}

                                            <div class="row mt-2 content-center">
                                                <div class="col-md-2 content-center">Phone:</div>
                                                <input type="text" maxlength="11" pattern="03[0-9]{9}" placeholder="03xxxxxxxxx" id="phone" required name="phone" autocomplete="off" value="{{ $pwdpinfo->phone ?? '03' }}" style="width:300px;" oninput="validatePhoneNumber(this)">
                                            </div>
                                            <script>
                                                document.addEventListener("DOMContentLoaded", function() {
                                                    var phoneInput = document.getElementById("phone");

                                                    if (phoneInput.value === '') {
                                                        phoneInput.value = '03';
                                                    }

                                                    phoneInput.addEventListener('click', function() {
                                                        var len = phoneInput.value.length;
                                                        phoneInput.setSelectionRange(len, len);
                                                    });
                                                });

                                                function validatePhoneNumber(input) {
                                                    var pattern = /^03[0-9]*$/;

                                                    if (!pattern.test(input.value)) {
                                                        input.value = '03';
                                                    }
                                                }
                                            </script>

                                            <div class="row mt-2 content-center">
                                                <div class="col-md-2 content-center">Name:</div>
                                                <input type="text" pattern="[a-zA-Z\s]+" style=width:250px placeholder="Full name" id="name" id="name" required name="name" autocomplete="off" value="{{ $pwdpinfo->name ?? '' }}" style=width:300px;>
                                            </div>

                                            <div class="row mt-2 content-center">
                                                <div class="col-md-3 content-center required">Relationship:</div>
                                                <input type="radio" name="relationship" value="Father_Name" id="fname" <?php if (null !== ($pwdpinfo->relationship ?? null)) {
                                                                                                                            echo $pwdpinfo->relationship == 'Father_Name' ? ' checked' : '';
                                                                                                                        } ?> autocomplete="off" required> Father
                                                <input style="margin-left: 5px" type="radio" name="relationship" value="Spouse_Name" id="sname" <?php if (null !== ($pwdpinfo->relationship ?? null)) {
                                                                                                                                                    echo $pwdpinfo->relationship == 'Spouse_Name' ? ' checked' : '';
                                                                                                                                                } ?> autocomplete="off" required> Spouse
                                            </div>

                                            <div class="row mt-2 content-center">
                                                <div class="col-md-4 content-center">Father/Spouse's:</div>
                                                <input type="text" pattern="[a-zA-Z\s]+" style=width:250px placeholder="Father's/ Spouse's Name:" id="fsname" required name="father_spouse_name" autocomplete="off" value="{{ $pwdpinfo->father_spouse_name ?? ''  }}" style=width:300px;>
                                            </div>

                                            <div class="row mt-2 content-center">
                                                <div class="col-md-4 content-center"> Qualification:</div>
                                                <select type="text" name="qualification" id="qualification" id="qualification" style=width:250px; class="form-control" autocomplete="off" required>
                                                    <option <?php if (null !== ($pwdpinfo->qualification ?? null)) {
                                                                echo $pwdpinfo->qualification == '' ? ' selected' : '';
                                                            } ?> disabled value="">Please
                                                        Select Qualification
                                                    </option>
                                                    <option <?php if (isset($pwdpinfo->qualification)) {
                                                                echo $pwdpinfo->qualification == '18 years' ? ' selected' : '';
                                                            } ?>value="18 years">18 years</option>
                                                    <option <?php if (isset($pwdpinfo->qualification)) {
                                                                echo $pwdpinfo->qualification == '16 years' ? ' selected' : '';
                                                            } ?> value="16 years">16 years</option>
                                                    <option <?php if (isset($pwdpinfo->qualification)) {
                                                                echo $pwdpinfo->qualification == '14 years' ? ' selected' : '';
                                                            } ?> value="14 years">14 years</option>
                                                    <option <?php if (isset($pwdpinfo->qualification)) {
                                                                echo $pwdpinfo->qualification == '12 years' ? ' selected' : '';
                                                            } ?> value="12 years">12 years</option>
                                                    <option <?php if (isset($pwdpinfo->qualification)) {
                                                                echo $pwdpinfo->qualification == '10 years' ? ' selected' : '';
                                                            } ?> value="10 years">10 years</option>
                                                    <option <?php if (isset($pwdpinfo->qualification)) {
                                                                echo $pwdpinfo->qualification == '8 years' ? ' selected' : '';
                                                            } ?> value="8 years">8 years</option>
                                                    <option <?php if (isset($pwdpinfo->qualification)) {
                                                                echo $pwdpinfo->qualification == '5 years' ? ' selected' : '';
                                                            } ?> value="5 years">5 years</option>
                                                    <option <?php if (isset($pwdpinfo->qualification)) {
                                                                echo $pwdpinfo->qualification == '4 years' ? ' selected' : '';
                                                            } ?> value="4 years">4 years</option>
                                                    <option <?php if (isset($pwdpinfo->qualification)) {
                                                                echo $pwdpinfo->qualification == '3 years' ? ' selected' : '';
                                                            } ?> value="3 years">3 years</option>
                                                    <option <?php if (isset($pwdpinfo->qualification)) {
                                                                echo $pwdpinfo->qualification == '2 years' ? ' selected' : '';
                                                            } ?> value="2 years">2 years</option>
                                                    <option <?php if (isset($pwdpinfo->qualification)) {
                                                                echo $pwdpinfo->qualification == '1 years' ? ' selected' : '';
                                                            } ?> value="1 years">1 years</option>
                                                    <option <?php if (isset($pwdpinfo->qualification)) {
                                                                echo $pwdpinfo->qualification == 'Prep' ? ' selected' : '';
                                                            } ?> value="Prep">Prep</option>
                                                    <option <?php if (isset($pwdpinfo->qualification)) {
                                                                echo $pwdpinfo->qualification == 'Nursery' ? ' selected' : '';
                                                            } ?> value="Nursery">Nursery</option>
                                                    <option <?php if (isset($pwdpinfo->qualification)) {
                                                                echo $pwdpinfo->qualification == 'None' ? ' selected' : '';
                                                            } ?> value="None">None</option>
                                                </select>
                                            </div>




                                            <div class="form-row mt-3 ml-1 mb-2">
                                                <div id="radio">
                                                    <label for="gender" class="required">Source of Travel:</label>
                                                    <br>
                                                    <input type="radio" id="travel_own" name="vehicle" value="own" autocomplete="off" required {{ isset($travelFromDatabase) && $travelFromDatabase === 'own' ? 'checked' : '' }}>
                                                    Own Vehicle
                                                    <input type="radio" id="travel_public" name="vehicle" value="public" autocomplete="off" required {{ isset($travelFromDatabase) && $travelFromDatabase === 'public' ? 'checked' : '' }}>
                                                    Public Transport
                                                </div>
                                            </div>
                                            <div class="form-row">
                                                <div class="form-holder form-holder-2 mt-2 mb-2" id="vehicleDropdown" style="display: none;">
                                                    <select id="vehiclelist_ownlist" name="vehicle_own" required>
                                                        <option value="" selected>Select Vehicle</option>
                                                        @foreach (App\Models\Vehicle::all() as $key => $value)
                                                        @if ($value->type == "own")
                                                        <option value="{{ $value->id }}" data-document="{{ $value->document }}">
                                                            {{ $value->name }}
                                                        </option>
                                                        @endif
                                                        @endforeach
                                                    </select>
                                                    <div id="licensecheck" style="display: none;">
                                                        <label for="" class="required">Attach your license:</label>
                                                        <input type="file" name="license" id="license" class="form-control" style="border-radius: 2px solid black;" accept=".png,.jpeg,.jpg,.pdf" onchange="validateFile(event, this)">
                                                    </div>

                                                </div>
                                            </div>
                                            <div class="form-row">
                                                <div class="form-holder form-holder-2 mt-2 mb-2" id="vehiclepublicDropdown" style="display: none;">
                                                    <select id="vehiclelist_public" name="vehicle_public" required>
                                                        <option value="" selected>Select Vehicle</option>
                                                        @foreach (App\Models\Vehicle::all() as $key => $value)
                                                        @if ($value->type == "public")
                                                        <option value="{{ $value->id }}" data-document="{{ $value->document }}">
                                                            {{ $value->name }}
                                                        </option>
                                                        @endif
                                                        @endforeach
                                                    </select>

                                                </div>
                                            </div>
                                            <script>
                                                document.querySelectorAll('input[name="vehicle"]').forEach(function(radio) {
                                                    radio.addEventListener('change', function() {
                                                        var vehicleDropdown = document.getElementById('vehicleDropdown');
                                                        var vehiclepublicDropdown = document.getElementById('vehiclepublicDropdown');
                                                        var licenseCheck = document.getElementById('licensecheck');
                                                        var licenseInput = document.getElementById('license');

                                                        if (this.value === 'own') {
                                                            vehicleDropdown.style.display = 'block';
                                                            vehiclepublicDropdown.style.display = 'none';
                                                            document.getElementById('vehiclelist_ownlist').required = true;
                                                            document.getElementById('vehiclelist_public').required = false;

                                                            // Reset public transport dropdown selection
                                                            document.getElementById('vehiclelist_public').value = '';

                                                            var selectedOption = document.getElementById('vehiclelist_ownlist').selectedOptions[0];
                                                            if (selectedOption && selectedOption.getAttribute('data-document') === 'required') {
                                                                licenseCheck.style.display = 'block';
                                                                licenseInput.required = true;
                                                            } else {
                                                                licenseCheck.style.display = 'none';
                                                                licenseInput.required = false;
                                                            }
                                                        } else if (this.value === 'public') {
                                                            vehicleDropdown.style.display = 'none';
                                                            vehiclepublicDropdown.style.display = 'block';
                                                            document.getElementById('vehiclelist_ownlist').required = false;
                                                            document.getElementById('vehiclelist_public').required = true;

                                                            // Reset own vehicle dropdown selection
                                                            document.getElementById('vehiclelist_ownlist').value = '';
                                                            licenseCheck.style.display = 'none';
                                                            licenseInput.required = false;
                                                            licenseInput.value = '';
                                                        }
                                                    });
                                                });

                                                // Handle initial state
                                                var selectedRadio = document.querySelector('input[name="vehicle"]:checked');
                                                if (selectedRadio) {
                                                    selectedRadio.dispatchEvent(new Event('change'));
                                                }

                                                document.getElementById('vehiclelist_ownlist').addEventListener('change', function() {
                                                    var selectedOption = this.selectedOptions[0];
                                                    var licenseCheck = document.getElementById('licensecheck');
                                                    var licenseInput = document.getElementById('license');
                                                    if (selectedOption.getAttribute('data-document') === 'required') {
                                                        licenseCheck.style.display = 'block';
                                                        licenseInput.required = true;
                                                    } else {
                                                        licenseCheck.style.display = 'none';
                                                        licenseInput.required = false;
                                                    }
                                                });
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






                                            <div class="row mt-2 content-center">
                                                <div class="col-md-4 content-center">Religion:</div>

                                                <select name="religion" id="religion" style=width:250px; class="form-control" autocomplete="off" required>
                                                    <option disabled value="{{ $pwdpinfo->religion ?? ''  }}">Please Select religion</option>
                                                    <option value="Muslim" <?php if (isset($pwdpinfo->religion)) {
                                                                                echo $pwdpinfo->religion == 'Muslim ' ? ' selected' : '';
                                                                            } ?>>Muslim</option>
                                                    <option <?php if (isset($pwdpinfo->religion)) {
                                                                echo $pwdpinfo->religion == 'Non-Muslim' ? ' selected' : '';
                                                            } ?> value="Non-Muslim">Non-Muslim
                                                    </option>
                                                    <option <?php if (isset($pwdpinfo->religion)) {
                                                                echo $pwdpinfo->religion == 'Christian' ? ' selected' : '';
                                                            } ?> value="Christian">Christian
                                                    </option>
                                                </select>
                                            </div>

                                            <div class="row mt-2 content-center">
                                                <div class="col-md-4 content-center">Nationality:</div>
                                                <select for="nationality" name="nationality" id="nationality" style=width:250px; class="form-control" autocomplete="off" required>
                                                    <option value="{{ $pwdpinfo->nationality ?? ''  }}" disabled selected>Select nationality
                                                    </option>
                                                    <option <?php if (isset($pwdpinfo->nationality)) {
                                                                echo $pwdpinfo->nationality == 'Pakistani' ? ' selected' : '';
                                                            } ?> value="Pakistani">Pakistani
                                                    </option>
                                                    <option <?php if (isset($pwdpinfo->nationality)) {
                                                                echo $pwdpinfo->nationality == 'Double Pakistani and Other' ? ' selected' : '';
                                                            } ?> value="Double Pakistani and Other">Double Pakistani and
                                                        Other</option>
                                                </select>
                                            </div>



                                            {{-- <div class="row mt-2 content-center">
                                                        <div class = "col-md-4 content-center">CNIC:</div>
                                                        <input type="text" id="cnic" name="cnic"
                                                               value="{{ $olddata[0]->cnic ?? '' }}" style="width:250px;"
                                            placeholder="NIC/CNIC/B-Form/NICOP NO:" maxlength="13">
                                        </div> --}}

                                        <div class="row mt-3 content-center">
                                            <div class="col-md-4 content-center" for="cnic_belong">CNIC Belongs:</div>

                                            <select name="cnic_belong" id="cnic_belong" required>
                                                <option disabled value="{{ $pwdpinfo->cnic_belong ?? ''  }}" selected>Select one</option>
                                                <option value="Mother CNIC">Mother CNIC</option>
                                                <option value="Father CNIC">Father CNIC</option>
                                                <option value="Own CNIC">Own CNIC</option>
                                                <option value="Birth Certificate">Birth Certificate</option>
                                                <option value="BForm">B-Form</option>
                                                <option value="Not Defined">Not Defined</option>
                                            </select>
                                        </div>

                                        <div class="row mt-3 content-center">
                                            <div class="col-md-4 content-center">Gender:</div>
                                            <select name="gender" id="gender" style=width:250px; placeholder="" required>
                                                <option value="{{ $pwdpinfo->gender ?? ''  }}" disabled selected>Gender:</option>
                                                <option value="Male">Male</option>
                                                <option value="Female">Female</option>
                                                <option value="Transgender">Transgender</option>
                                            </select>
                                        </div>

                                        <div class="row mt-3 content-center">
                                            <div class="col-md-4 content-center">Marital Status:</div>

                                            <select name="maritalstatus" id="maritalstatus" style=width:250px; placeholder="Married Status:" required>
                                                <option value="{{ $pwdpinfo->maritalstatus ?? ''  }}" selected disabled>Select Marital Status
                                                </option>
                                                <option value="Single">Single</option>
                                                <option value="Married">Married</option>
                                                <option value="Divorced">Divorced</option>
                                                <option value="Widow">Widow</option>
                                            </select>
                                        </div>

                                        <div class="row mt-3 content-center">
                                            <div class="col-md-4 content-center">Birth Date:</div>
                                            <input type="date" id="dob" name="dob" value="{{ $pwdpinfo->dob ?? ''  }}" style=width:150px; required>
                                        </div>

                                        {{-- <div class = "col-md-6">
                                                        <select class="form-control" id="typeofd" name="typeofd"
                                                            style=width:250px;>
                                                            <option value="">Select Type of Disability</option>
                                                            @foreach (App\Models\Type::all() as $key => $value)
                                                                @if ($value->id != 11)
                                                                    <option value="{{ $value->id }}">
                                        {{ $value->name }}</option>
                                        @endif
                                        @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <select class="form-control" id="causeofd" name="causeofd" style="width:250px;">
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <select class="form-control" id="natureofd" name="natureofd" style=width:250px;>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <td> <select class="form-control" id="prosthisis" name="prosthisis" style=width:250px;>
                                            </select>
                                    </div>

                                    <div class="col-md-6">
                                        <select class="form-control" id="mequip" name="mequip" style=width:250px;>
                                        </select>
                                    </div> --}}


                                    <div class="col-md-6">
                                        <input type="text" id="paddress" name="paddress" style=width:250px; placeholder="Permanent Address:" value="{{ $pwdpinfo->paddress ?? ''  }}" required>
                                    </div>

                                    <div class="col-md-6">
                                        <input type="text" id="ppaddress" name="ppaddress" style=width:250px; placeholder="Present Address:" value="{{ $pwdpinfo->ppaddress ?? ''  }}" required>
                                    </div>

                                    {{-- <div class = "row">
                                                        <div class = "col-md-6">
                                                            <label for="fittowork"
                                                                style ="margin-left:20px; line-height:2em;">Fit To
                                                                Work:</label>
                                                        </div>

                                                        <select name="fittowork" id="fittowork">
                                                            <option value="">Select one</option>
                                                            <option value="Yes">Yes</option>
                                                            <option value="No">No</option>
                                                        </select>
                                                    </div>

                                                    <div class = "row">
                                                        <div class = "col-md-6">
                                                            <label for="job" style ="margin-left:20px;">Fit For Job
                                                                :</label>
                                                        </div>
                                                        <input type="text" id="job" name="job"
                                                            style=width:250px;>

                                                    </div> --}}

                                    {{-- <div class = "row">
                                                        <div class = "col-md-6">
                                                            <label for="training" style ="margin-left:20px;">Need
                                                                Training:</label>
                                                        </div>

                                                        <select class="form-control" id="training" name="training"
                                                            style="width:250px;">
                                                        </select>

                                                    </div> --}}

                                </div>
                                <input type="submit" value="Submit" style="margin-left:45%; text-align:center; padding:5px; margin-top:10px; margin-bottom:10px; background-color:#0e3e65; color:white;">





                                <script>
                                    $(document).ready(function() {
                                        $('#typeofd').on('change', function() {
                                            var type_id = this.value;
                                            console.log('type_id');
                                            $("#causeofd").html('');
                                            $.ajax({

                                                url: "{{ url('get-sdisability-by-mdisability') }}",
                                                type: "post",
                                                data: {
                                                    type_id: type_id,
                                                    _token: '{{ csrf_token() }}'
                                                },
                                                dataType: 'json',
                                                success: function(result) {
                                                    $('#causeofd').html(
                                                        '<option value="">Select Cause of Disability</option>');
                                                    $.each(result.causes, function(key, value) {
                                                        $("#causeofd").append('<option value="' + value.id + '">' +
                                                            value.name + '</option>');
                                                    });

                                                }
                                            });
                                        });
                                        $('#typeofd').on('change', function() {
                                            var type_id = this.value;
                                            console.log('type_id');
                                            $("#training").html('');
                                            $.ajax({
                                                url: "{{ url('get-training-by-typeofd') }}",
                                                type: "post",
                                                data: {
                                                    type_id: type_id,
                                                    _token: '{{ csrf_token() }}'
                                                },
                                                dataType: 'json',
                                                success: function(result) {
                                                    $('#training').html(
                                                        '<option value="" selected>Select Training</option>');
                                                    $.each(result.training, function(key, value) {
                                                        $("#training").append('<option value="' + value.id + '">' +
                                                            value.name + '</option>');
                                                    });

                                                }
                                            });
                                        });
                                        $('#typeofd').on('change', function() {
                                            var type_id = this.value;
                                            $("#natureofd").html('');
                                            $.ajax({
                                                url: "{{ url('get-type-by-disability') }}",
                                                type: "post",
                                                data: {
                                                    type_id: type_id,
                                                    _token: '{{ csrf_token() }}'
                                                },
                                                dataType: 'json',
                                                success: function(result) {
                                                    $('#natureofd').html(
                                                        '<option value="">Select Nature of Disability</option>');
                                                    $.each(result.natures, function(key, value) {
                                                        $("#natureofd").append('<option value="' + value.id + '">' +
                                                            value.name + '</option>');
                                                    });
                                                }
                                            });
                                        });

                                        $('#typeofd').on('change', function() {
                                            var type_id = this.value;
                                            $("#prosthisis").html('');
                                            $.ajax({
                                                url: "{{ url('get-causes-by-type') }}",
                                                type: "POST",
                                                data: {
                                                    type_id: type_id,
                                                    _token: '{{ csrf_token() }}'
                                                },
                                                dataType: 'json',
                                                success: function(result) {
                                                    $('#prosthisis').html('<option value="">Select Prosthesis</option>');
                                                    $.each(result.prothesiss, function(key, value) {
                                                        $("#prosthisis").append('<option value="' + value.id +
                                                            '">' + value.name + '</option>');
                                                    });
                                                }
                                            });
                                        });


                                        $('#typeofd').on('change', function() {
                                            var type_id = this.value;
                                            $("#mtreat").html('');
                                            $.ajax({
                                                url: "{{ url('get-natures-by-type') }}",
                                                type: "POST",
                                                data: {
                                                    type_id: type_id,
                                                    _token: '{{ csrf_token() }}'
                                                },
                                                dataType: 'json',
                                                success: function(result) {
                                                    $('#mtreat').html('<option value="">Select Medical Treatment</option>');
                                                    $.each(result.mtreatments, function(key, value) {
                                                        $("#mtreat").append('<option value="' + value.id + '">' +
                                                            value.name + '</option>');
                                                    });
                                                }
                                            });
                                        });
                                        $('#typeofd').on('change', function() {
                                            var type_id = this.value;
                                            $("#mequip").html('');
                                            $.ajax({
                                                url: "{{ url('get-equip-by-type') }}",
                                                type: "POST",
                                                data: {
                                                    type_id: type_id,
                                                    _token: '{{ csrf_token() }}'
                                                },
                                                dataType: 'json',
                                                success: function(result) {
                                                    $('#mequip').html(
                                                        '<option value="">Select Medical Equipments</option>');
                                                    $.each(result.mequipments, function(key, value) {
                                                        $("#mequip").append('<option value="' + value.id + '">' +
                                                            value.name + '</option>');
                                                    });
                                                }
                                            });
                                        });
                                    });
                                </script>

                                <script>
                                    $(document).ready(function() {
                                        $('#regdt').on('change', function() {
                                            var regdt_id = this.value;
                                            $("#regd").html('');
                                            $.ajax({
                                                url: "{{ url('REGD-B') }}",
                                                type: "POST",
                                                data: {
                                                    regdt_id: regdt_id,
                                                    _token: '{{ csrf_token() }}'
                                                },
                                                dataType: 'json',
                                                success: function(result) {
                                                    $('#regd').html('<option value="">Select District</option>');
                                                    $.each(result.regds, function(key, value) {
                                                        $("#regd").append('<option value="' + value.name + '">' +
                                                            value.name + '</option>');
                                                    });
                                                    $('#regb').html('<option value="">Select District First</option>');
                                                }
                                            });
                                        });
                                        $('#regd').on('change', function() {
                                            var regd_id = this.value;
                                            $("#regb").html('');
                                            $.ajax({
                                                url: "{{ url('REGB') }}",
                                                type: "POST",
                                                data: {
                                                    regd_id: regd_id,
                                                    _token: '{{ csrf_token() }}'
                                                },
                                                dataType: 'json',
                                                success: function(result) {
                                                    $('#regb').html('<option value="">Select Medical Board</option>');
                                                    $.each(result.regbs, function(key, value) {
                                                        $("#regb").append('<option value="' + value.name + '">' +
                                                            value.name + '</option>');
                                                    });
                                                }
                                            });
                                        });
                                    });
                                </script>
                                @endsection
                            </div>
                        </div>
                </div>
            </div>
        </div>
</x-app-layout>

<script>
    document.getElementById('image').addEventListener('change', function(event) {
        const file = event.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('image-preview').src = e.target.result;
            }
            reader.readAsDataURL(file);
        }
    });
</script>

<script>
    document.getElementById('regn').addEventListener('input', function(e) {
        let value = e.target.value;
        value = value.replace(/[^0-9-]/g, '');
        if (value.startsWith('-')) {
            value = value.slice(1);
        }
        let parts = value.split('-');
        if (parts.length > 2) {
            value = parts[0] + '-' + parts[1];
        }
        if (parts[0].length > 5) {
            value = parts[0].slice(0, 5) + (parts[1] ? '-' + parts[1] : '');
        }
        if (parts[1] && parts[1].length > 4) {
            value = parts[0] + '-' + parts[1].slice(0, 4);
        }
        e.target.value = value;
    });

    function disableFormInputs() {
        var inputs = document.querySelectorAll('form input');
        inputs.forEach(function(input) {
            input.disabled = true;
        });

        var selects = document.querySelectorAll('form select');
        selects.forEach(function(select) {
            select.disabled = true;
        });
    }

    function populateFormFields(pwdpinfo) {
        if (pwdpinfo) {
            
            document.getElementById('regdate').value = pwdpinfo.regdate;
            document.getElementById('phone').value = pwdpinfo.phone;
            document.getElementById('name').value = pwdpinfo.name;
            if (pwdpinfo.relationship == 'Father_Name') {
                document.getElementById('fname').checked = true;
            }
            if (pwdpinfo.relationship == 'Spouse_Name') {
                document.getElementById('sname').checked = true;
            }
            document.getElementById('qualification').value = pwdpinfo.qualification;
            document.getElementById('fsname').value = pwdpinfo.father_spouse_name;
            document.getElementById('religion').value = pwdpinfo.religion;
            document.getElementById('nationality').value = pwdpinfo.nationality || '';
            document.getElementById('switch_left').value = pwdpinfo.switch_left || '';
            document.getElementById('switch_right').value = pwdpinfo.switch_right || '';
            document.getElementById('cnic').value = pwdpinfo.cnic || '';
            document.getElementById('crms').value = pwdpinfo.crms || '';
            document.getElementById('cnic_belong').value = pwdpinfo.cnic_belong || '';
            document.getElementById('gender').value = pwdpinfo.gender || '';
            document.getElementById('maritalstatus').value = pwdpinfo.maritalstatus || '';
            document.getElementById('dob').value = pwdpinfo.dob || '';
            document.getElementById('paddress').value = pwdpinfo.paddress || '';
            document.getElementById('ppaddress').value = pwdpinfo.ppaddress || '';
            document.getElementById('profilepic1').value = pwdpinfo.image || '';

            // For Profile Picture
            var imgElement = document.getElementById('img');
            if (pwdpinfo.image) {
                imgElement.href = "{{ asset('uploads/profileimg') }}/" + pwdpinfo.image;
                imgElement.style.display = 'block';
            } else {
                imgElement.style.display = 'none';
            }
        }
    }
    
    function checkPCRDP() {
        var regdt = document.getElementById('regdt').value;
        var regd = document.getElementById('regd').value;
        var regb = document.getElementById('regb').value;
        var regn = document.getElementById('regn').value;
        var pcrdp = 'PCRDP/' + regdt + '/' + regd + '/' + regb + '-PB-' + regn;
        // alert(pcrdp);

        var cnic = document.getElementById('cnic').value;
        if (cnic == '') {
            cnic = 0;
        }
        var crms = document.getElementById('crms').value;
        if (crms == '') {
            crms = 'empty';
        }
        $.ajax({
            url: "{{ route('check-pcrdp') }}",
            type: "POST",
            data: {
                regdt: regdt,
                regd: regd,
                regb: regb,
                regn: regn,
                cnic: cnic,
                crms: crms,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                console.log(response);
                if (response.existsPCRDP) {
                    alert("This PCRDP No Is already Exists. Try Another PCRDP NO")
                    disableFormInputs();
                }
                if (response.existsSp) {
                    alert("This PCRDP No Is already Exists in Service Provider. Try Another PCRDP NO")
                    disableFormInputs();
                }
                if (response.existsCNIC) {
                    populateFormFields(response.pwdpinfo);
                }
            }
        });
    }

    function disableFormInputs() {
        var inputs = document.querySelectorAll('form input');
        inputs.forEach(function(input) {
            input.disabled = true;
        });

        var selects = document.querySelectorAll('form select');
        selects.forEach(function(select) {
            select.disabled = true;
        });
    }

    document.getElementById('cnic').addEventListener('change', checkPCRDP);
    document.getElementById('regn').addEventListener('change', checkPCRDP);
</script>

<script>
    document.getElementById('crms').addEventListener('blur', function() {
        var crmsInput = document.getElementById('crms');
        var crmsValue = crmsInput.value;
        var pattern = /^[a-zA-Z0-9]{10,14}$/;
        
        if (crmsValue && !pattern.test(crmsValue)) {
           alert('Please enter a valid CRMS number. It should be between 10 and 14 alphanumeric characters.');
        }
    });
</script>