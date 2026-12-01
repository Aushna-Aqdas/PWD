<!DOCTYPE html>
<html>

<head>
    <style>
        .required:after {
            content: " *";
            color: red;
        }

        .urdu-text {
            font-size: medium;
            color: white;
            display: flex;
            justify-content: right;


        }

        .radio {
            color: white;
        }
    </style>
    {{-- for ading education table --}}

    {{-- form validation --}}
    <style>
        .hidden {
            display: none;
        }

        label {
            display: block;
            margin: 1px;
            /* padding: 1px; */
        }

        .field {
            margin: 1px;
            padding: 1px;
        }

        input:focus:required:invalid {
            background-color: pink;
            color: white;
        }

        input:required:valid {
            background-color: white;
            color: black;
        }

        input:required {
            border-color: #800000;
            border-width: 3px;
        }

        input:required:invalid {
            border-color: #c00000;
        }


        select . {
            background: red;
        }




        /* select:focus:required:invalid {
            background-color: pink;
            color: pink;
        }

        select:focus:required:invalid {
            background-color: pink;
            color: white;
        } */
    </style>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- end --}}
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

    <meta charset="utf-8">
    <title>Registration Form</title>
    <!-- Mobile Specific Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <!-- Font-->
    <link rel="stylesheet" type="text/css" href="/css/nunito-font.css">
    <link rel="stylesheet" type="text/css"
        href="/fonts/material-design-iconic-font/css/material-design-iconic-font.min.css">
    <!-- Main Style Css -->
    <link rel="stylesheet" href="/css/style.css" />
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/3.3.7/js/bootstrap.min.js">
    </script>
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
    </style>
    <!-- <button> submit css -->
</head>

<body>

    <div class="page-content">
        <div class="wizard-v5-content">
            <div class="wizard-form">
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
                        <form class="form-register" id="findProducts" method="post" enctype="multipart/form-data">
                            @csrf
                            <div id="form-total-pwdboard" style="padding: 10px;">
                                <!-- SECTION 1 -->
                                {{-- Personal information --}}
                                <h2>
                                    <span class="step-icon"><i class="zmdi zmdi-check"></i></span>
                                    <span class="step-text">1: &nbsp Personal Information</span>
                                </h2>
                                <section>
                                    <div class="inner">
                                        <div class="form-row" style="margin-top:-14px;">
                                            <div class="form-holder">
                                                <label for="firstname" class="required">First Name: (پہلا نام )</label>
                                                <input type="text" pattern="[a-zA-Z\s]+" required
                                                    placeholder="Please enter your firstname" class="form-control"
                                                    id="firstname" name="firstname" autocomplete="off"
                                                    value="{{ old('firstname') ?? ($pwdpinfos == null ? '' : $pwdpinfos->firstname) }}"
                                                    onchange="showDraft('firstname', this.value)">
                                                <small id="firstname-error" style="color: red;"></small>
                                                <p class="urdu-text">
                                                    اپنا پہلا نام لکھیں
                                                </p>
                                                <script>
                                                    document.getElementById('firstname').addEventListener('input', function() {
                                                        var usernameInput = this.value;
                                                        var fieldName = this.name;
                                                        var fieldValue = this.value;
                                                        var pattern = /^[a-zA-Z\s]+$/;
                                                        if (!pattern.test(usernameInput)) {
                                                            document.getElementById('firstname-error').textContent =
                                                                'First Name must contain only alphabetic characters and spaces.';
                                                            this.setCustomValidity('Invalid input');
                                                        } else {
                                                            document.getElementById('firstname-error').textContent = '';
                                                            this.setCustomValidity('');
                                                            saveToDraftPwdpinfos(fieldName, fieldValue);
                                                        }
                                                    });
                                                </script>
                                            </div>
                                            <div class="form-holder">
                                                <label for="lastname">Last Name: (آخری نام )</label>
                                                <input type="text" pattern="[a-zA-Z\s]+"
                                                    placeholder="Please enter your lastname" class="form-control"
                                                    id="lastname" name="lastname" autocomplete="off"
                                                    value="{{ old('lastname') ?? ($pwdpinfos == null ? '' : $pwdpinfos->lastname) }}">
                                                <small id="lastname-error" style="color: red;"></small>
                                                <p class="urdu-text">
                                                    اپنا آخری نام لکھیں
                                                </p>

                                                <script>
                                                    document.getElementById('lastname').addEventListener('input', function() {
                                                        var lastNameInput = this.value.trim();
                                                        var firstNameInput = document.getElementById('firstname').value.trim();

                                                        var fieldName = this.name;
                                                        var fieldValue = this.value;

                                                        console.log(fieldName, fieldValue);

                                                        // Check if first name is not filled
                                                        if (firstNameInput === '') {
                                                            this.value = ''; // Clear the last name input
                                                            window.location.href = '#firstname';
                                                            document.getElementById('firstname').focus();
                                                        } else {
                                                            var pattern = /^[a-zA-Z\s]+$/;
                                                            if (!pattern.test(lastNameInput)) {
                                                                document.getElementById('lastname-error').textContent =
                                                                    'Last Name must contain only alphabetic characters and spaces.';
                                                                this.setCustomValidity('Invalid input');
                                                            } else {
                                                                document.getElementById('lastname-error').textContent = '';
                                                                this.setCustomValidity('');
                                                                saveToDraftPwdpinfos(fieldName, fieldValue); // Corrected function name
                                                            }
                                                        }
                                                    });

                                                    function saveToDraftPwdpinfos(field, value) {
                                                        fetch('/saveTodraft', {
                                                                method: 'POST',
                                                                headers: {
                                                                    'Content-Type': 'application/json',
                                                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                                                },
                                                                body: JSON.stringify({
                                                                    field: field,
                                                                    value: value,
                                                                    id: {
                                                                        {
                                                                            $id
                                                                        }
                                                                    },
                                                                }),
                                                            })
                                                            .then(response => response.json())
                                                            .then(data => console.log(data))
                                                            .catch(error => console.error('Error:', error));
                                                    }
                                                </script>

                                            </div>
                                        </div>

                                        <div class="form-row" style="margin-top: -14px;">
                                            <div id="radio">
                                                <label for="fatherRelationship" class="required">Relationship:
                                                    (رشتہ)</label>
                                                <input type="radio" id="relationship_father" name="relationship"
                                                    value="Father_Name" autocomplete="off" required
                                                    {{ isset($relationshipTypeFromDatabase) && $relationshipTypeFromDatabase === 'Father_Name' ? 'checked' : '' }}>
                                                Father
                                                <input type="radio" id="relationship_spouse" name="relationship"
                                                    value="Spouse_Name" autocomplete="off" required
                                                    {{ isset($relationshipTypeFromDatabase) && $relationshipTypeFromDatabase === 'Spouse_Name' ? 'checked' : '' }}>
                                                Spouse

                                            </div>

                                            <script>
                                                // Assuming you have multiple radio buttons with the same name 'relationship'
                                                var radioButtons = document.getElementsByName('relationship');
                                                console.log('radioButtons', radioButtons)
                                                radioButtons.forEach(function(radioButton) {
                                                    radioButton.addEventListener('click', function() {

                                                        var fieldName = 'relationship';
                                                        var fieldValue = this.value;

                                                        saveToDraftPwdpinfos(fieldName, fieldValue);
                                                        var firstNameInput = document.getElementById('firstname').value.trim();
                                                        if (firstNameInput === '') {
                                                            window.location.href = '#firstname';
                                                            document.getElementById('firstname').focus();
                                                            radioButton.checked = false;

                                                        }

                                                    });
                                                });

                                                var radioBs = document.getElementsByName('gender');
                                                radioBs.forEach(function(rd) {
                                                    rd.addEventListener('click', function() {
                                                        var fieldName = 'gender';
                                                        var fieldValue = this.value;
                                                        saveToDraftPwdpinfos(fieldName, fieldValue);
                                                    });
                                                });
                                            </script>
                                            <div class="form-holder">
                                                <input type="text" placeholder="Enter Name" required
                                                    pattern="[a-zA-Z\s]+" class="form-control" id="father_spouse_name"
                                                    name="father_spouse_name" autocomplete="off"
                                                    value="{{ old('father_spouse_name') ?? ($pwdpinfos == null ? '' : $pwdpinfos->father_spouse_name) }}"
                                                    onchange="saveToDraftPwdpinfos('father_spouse_name', this.value)">
                                                <small id="father_spouse_name-error" style="color: red;"></small>
                                                <p class="urdu-text"> اپنا رشتہ بتائیے </p>
                                                <script>
                                                    document.getElementById('father_spouse_name').addEventListener('input', function() {
                                                        var fatherSpouseNameInput = this.value.trim();
                                                        var firstNameInput = document.getElementById('firstname').value.trim();

                                                        // Check if both first name and last name are not filled
                                                        if (firstNameInput === '') {
                                                            // Redirect to either first name or last name field
                                                            this.value = '';
                                                            window.location.href = '#firstname';
                                                            document.getElementById('firstname').focus();
                                                        } else {
                                                            // Validate Father/Spouse Name
                                                            var pattern = /^[a-zA-Z\s]+$/;
                                                            if (!pattern.test(fatherSpouseNameInput)) {
                                                                document.getElementById('father_spouse_name-error').textContent =
                                                                    'Father/Spouse Name must contain only alphabetic characters and spaces.';
                                                                this.setCustomValidity('Invalid input');
                                                            } else {
                                                                document.getElementById('father_spouse_name-error').textContent = '';
                                                                this.setCustomValidity('');

                                                                var fieldName = 'relationship';
                                                                var fieldValue = document.querySelector('input[name="relationship"]:checked').value;
                                                                saveToDraftPwdpinfos(fieldName, fieldValue);
                                                            }
                                                        }
                                                    });
                                                </script>
                                            </div>
                                        </div>

                                        <div class="form-row" style="margin-top:-14px;">
                                            <div id="radio">
                                                <label for="gender" class="required">Gender: (جنس )</label>
                                                <input type="radio" id="gender" name="gender" value="Male"
                                                    autocomplete="off"
                                                    {{ isset($genderTypeFromDatabase) && $genderTypeFromDatabase === 'Male' ? 'checked' : '' }}>
                                                Male
                                                <input type="radio" name="gender" id="gender" value="Female"
                                                    autocomplete="off"
                                                    {{ isset($genderTypeFromDatabase) && $genderTypeFromDatabase === 'Female' ? 'checked' : '' }}>
                                                Female
                                                <input type="radio" name="gender" id="gender"
                                                    value="Transgender" autocomplete="off"
                                                    {{ isset($genderTypeFromDatabase) && $genderTypeFromDatabase === 'Transgender' ? 'checked' : '' }}>
                                                Transgender
                                                <p class="urdu-text">اپنی جنس بتائیں</p>
                                            </div>


                                            <script>
                                                ['maleGender', 'femaleGender', 'transgenderGender'].forEach(function(genderId) {
                                                    var genderElement = document.getElementById(genderId);
                                                    genderElement.addEventListener('click', function() {
                                                        handleGenderClick('firstname', 'father_spouse_name', genderElement);
                                                    });
                                                });

                                                function handleGenderClick(firstNameId, errorId, inputFieldId, genderElement) {
                                                    var firstNameInput = document.getElementById(firstNameId).value.trim();
                                                    if (firstNameInput === '') {
                                                        window.location.href = '#firstname';
                                                        document.getElementById('firstname').focus();
                                                        genderElement.checked = false;
                                                    } else {
                                                        var fatherSpouseNameInput = document.getElementById(inputFieldId).value.trim();
                                                        var pattern = /^[a-zA-Z\s]+$/;
                                                        if (!pattern.test(fatherSpouseNameInput)) {
                                                            document.getElementById('father_spouse_name-error').textContent =
                                                                'Father/Spouse Name must contain only alphabetic characters and spaces.';
                                                            genderElement.setCustomValidity('Invalid input');
                                                            genderElement.checked = false;
                                                        } else if {
                                                            document.getElementById('father_spouse_name-error').textContent = '';
                                                            genderElement.setCustomValidity('');
                                                        }
                                                    }
                                                }
                                            </script>
                                        </div>

                                        <input type="hidden" id="id" name="users_id"
                                            value="{{ $id }}">

                                        <div class="form-row form-row-date">
                                            <div class="form-holder form-holder-2">
                                                <label for="cnic" class="required">CNIC/CRMS: (قومی شناختی کارڈ
                                                    نمبر)</label>
                                                @auth
                                                    @if (is_null($users->cnic))
                                                        <input type="text"
                                                            placeholder="Please enter without space/dash XXXXXXXXXXXXX"
                                                            value="{{ $users->crms }}" name="cnic" id="cnic"
                                                            required="" autocomplete="off"
                                                            value="{{ old('crms') ?? ($pwdpinfos == null ? '' : $pwdpinfos->crms) }}"
                                                            readonly>
                                                    @else
                                                        <input type="text"
                                                            placeholder="Please enter without space/dash XXXXXXXXXXXXX"
                                                            maxlength="13" pattern="[0-9]{13}"
                                                            data-inputmask="'mask': '9999999999999'"
                                                            value="{{ $users->cnic }}" name="cnic" id="cnic"
                                                            required="" autocomplete="off"
                                                            value="{{ old('cnic') ?? ($pwdpinfos == null ? '' : $pwdpinfos->cnic) }}"
                                                            readonly>
                                                    @endif
                                                @endauth

                                            </div>
                                            <div class="form-holder form-holder-2">
                                                <p class="urdu-text" style="padding-top:45px;">اپنا قومی شناختی کارڈ
                                                    نمبر فراہم کریں۔</p>
                                            </div>
                                        </div>

                                        <div class="form-row" style="margin-top:-14px;">
                                            <div class="form-holder form-holder">
                                                <label for="dob" class="required">Date of Birth: (تاریخ پیدائش -
                                                    شناختی کارڈ کے مطابق )</label>
                                                <input type="date" required placeholder="select date"
                                                    class="form-control" id="dob" name="dob"
                                                    autocomplete="off"
                                                    value="{{ old('dob') ?? ($pwdpinfos == null ? '' : $pwdpinfos->dob) }}"
                                                    onchange="saveToDraftPwdpinfos('dob', this.value)">
                                            </div>

                                            <script>
                                                ['maleGender', 'femaleGender', 'transgenderGender'].forEach(function(genderId) {
                                                    var genderElement = document.getElementById(genderId);
                                                    genderElement.addEventListener('click', function() {
                                                        handleRadioClick('firstname', genderElement);
                                                    });
                                                });

                                                document.getElementById('dob').addEventListener('input', function() {
                                                    handleDateOfBirthInput('firstname', 'father_spouse_name', 'dob');
                                                });

                                                document.getElementById('regdate').addEventListener('input', function() {
                                                    handleRegDateInput('firstname', 'father_spouse_name', 'regdate');
                                                });

                                                function handleRadioClick(firstNameId, errorId, radioElement) {
                                                    var firstNameInput = document.getElementById(firstNameId).value.trim();

                                                    if (firstNameInput === '') {
                                                        window.location.href = '#firstname';
                                                        document.getElementById('firstname').focus();
                                                        radioElement.checked = false;
                                                    }
                                                }

                                                function handleDateOfBirthInput(firstNameId, errorId, inputFieldId, dobId) {
                                                    var firstNameInput = document.getElementById(firstNameId).value.trim();
                                                    var fatherSpouseNameInput = document.getElementById(inputFieldId).value.trim();
                                                    if (firstNameInput === '' || fatherSpouseNameInput === '') {
                                                        window.location.href = firstNameInput === '' ? '#firstname' : '#father_spouse_name';
                                                        document.getElementById(firstNameInput === '' ? 'firstname' : 'father_spouse_name').focus();
                                                        document.getElementById(dobId).value = ''; // Clear the date of birth input
                                                    } else {
                                                        var pattern = /^[a-zA-Z\s]+$/;
                                                        if (!pattern.test(fatherSpouseNameInput)) {
                                                            document.getElementById('father_spouse_name-error').textContent =
                                                                'Father/Spouse Name must contain only alphabetic characters and spaces.';
                                                            document.getElementById(dobId).value = ''; // Clear the date of birth input
                                                        } else {
                                                            document.getElementById('father_spouse_name-error').textContent = '';
                                                            saveToDraftPwdpinfos('dob', this.value);
                                                        }
                                                    }
                                                }

                                                function handleRegDateInput(firstNameId, errorId, inputFieldId, regdateId) {
                                                    var firstNameInput = document.getElementById(firstNameId).value.trim();
                                                    var fatherSpouseNameInput = document.getElementById(inputFieldId).value.trim();
                                                    var dobInput = document.getElementById('dob').value.trim();

                                                    if (firstNameInput === '' || fatherSpouseNameInput === '' || dobInput === '') {
                                                        window.location.href = firstNameInput === '' ? '#firstname' : (fatherSpouseNameInput === '' ?
                                                            '#father_spouse_name' : '#dob');
                                                        document.getElementById(firstNameInput === '' ? 'firstname' : (fatherSpouseNameInput === '' ?
                                                            'father_spouse_name' : 'dob')).focus();
                                                        document.getElementById(regdateId).value = ''; // Clear the registration date input
                                                    } else {
                                                        var pattern = /^[a-zA-Z\s]+$/;
                                                        if (!pattern.test(fatherSpouseNameInput)) {
                                                            document.getElementById('father_spouse_name-error').textContent =
                                                                'Father/Spouse Name must contain only alphabetic characters and spaces.';
                                                            document.getElementById(regdateId).value = ''; // Clear the registration date input
                                                        } else {
                                                            document.getElementById('father_spouse_name-error').textContent = '';
                                                        }
                                                    }
                                                }
                                            </script>
                                            <div class="form-holder form-holder">
                                                <p class="urdu-text" style="padding-top: 45px;"> اپنی تاریخ پیدائش
                                                    بتائیں</p>
                                            </div>
                                        </div>

                                        <div class="form-row" style="margin-top:-14px;">
                                            {{-- <div class="form-holder form-holder">
                                                <label for="regdate" class="required">Registration Date: (رجسٹریشن کی
                                                    تاریح)</label>
                                                <input type="date" placeholder="select date" class="form-control" id="regdate" name="regdate" autocomplete="off" value="{{ old('regdate') ?? ($pwdpinfos == null ? '' : $pwdpinfos->regdate) }}" required onchange="saveToDraftPwdpinfos('regdate', this.value)" max="{{ \Carbon\Carbon::now()->toDateString() }}">
                                            </div> --}}

                                            <div class="form-holder form-holder">
                                                <label for="regdate" class="required">Registration Date: (رجسٹریشن کی
                                                    تاریح)</label>
                                                <input type="date" placeholder="select date" class="form-control"
                                                    id="regdate" name="regdate" autocomplete="off"
                                                    value="{{ \Carbon\Carbon::now()->toDateString() }}" required
                                                    readonly>
                                            </div>


                                            <div class="form-holder form-holder">
                                                <p class="urdu-text" style="padding-top: 45px;">اپنی رجسٹریشن کی تاریخ
                                                    بتائیں</p>
                                            </div>
                                        </div>


                                        <div class="form-row" style="margin-top:-14px;">
                                            <div class="form-holder form-holder-2">
                                                <label for="dob" class="required">age: </label>
                                                <h3 style="color:32A80F" class="form-control" id="result"
                                                    align="left"></h3>
                                            </div>
                                            <div class="form-holder form-holder-2">
                                                <p class="urdu-text" style="padding-top: 45px;">اپنی عمر بتائیں</p>
                                            </div>
                                        </div>

                                        <div class="form-row" style="margin-top:-14px;">
                                            <div class="form-holder">
                                                <label for="agegroup" class="required">Age Group: (عمرکی حد)</label>
                                                <select type="text" name="agegroup" required id="agegroup"
                                                    class="" autocomplete="off"
                                                    value="{{ old('agegroup') ?? ($pwdpinfos == null ? '' : $pwdpinfos->agegroup) }}"
                                                    required onchange="saveToDraftPwdpinfos('agegroup', this.value)">
                                                    <option value="" selected disabled>Please Select your Age
                                                    </option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->agegroup == '0-5' ? 'selected' : '') }}
                                                        value="0-5">0-5</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->agegroup == '6-10' ? 'selected' : '') }}
                                                        value="6-10">6-10</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->agegroup == '11-15' ? 'selected' : '') }}
                                                        value="11-15">11-15</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->agegroup == '16-20' ? 'selected' : '') }}
                                                        value="16-20">16-20</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->agegroup == '21-25' ? 'selected' : '') }}
                                                        value="21-25">21-25</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->agegroup == '26-30' ? 'selected' : '') }}
                                                        value="26-30">26-30</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->agegroup == '31-35' ? 'selected' : '') }}
                                                        value="31-35">31-35</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->agegroup == '36-40' ? 'selected' : '') }}
                                                        value="36-40">36-40</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->agegroup == '41-45' ? 'selected' : '') }}
                                                        value="41-45">41-45</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->agegroup == '46-50' ? 'selected' : '') }}
                                                        value="46-50">46-50</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->agegroup == '51-55' ? 'selected' : '') }}
                                                        value="51-55">51-55</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->agegroup == '56-60' ? 'selected' : '') }}
                                                        value="56-60">56-60</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->agegroup == '61-65' ? 'selected' : '') }}
                                                        value="61-65">61-65</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->agegroup == '66-70' ? 'selected' : '') }}
                                                        value="66-70">66-70</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->agegroup == '71-75' ? 'selected' : '') }}
                                                        value="71-75">71-75</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->agegroup == '76-100' ? 'selected' : '') }}
                                                        value="76-100">76-100</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->agegroup == '101-120' ? 'selected' : '') }}
                                                        value="101-120">101-120</option>
                                                </select>

                                                <script>
                                                    ['maleGender', 'femaleGender', 'transgenderGender'].forEach(function(genderId) {
                                                        var genderElement = document.getElementById(genderId);
                                                        genderElement.addEventListener('click', function() {
                                                            handleRadioClick('firstname', genderElement);
                                                        });
                                                    });

                                                    document.getElementById('dob').addEventListener('input', function() {
                                                        handleDateOfBirthInput('firstname', 'father_spouse_name', 'dob');
                                                    });

                                                    document.getElementById('regdate').addEventListener('input', function() {
                                                        handleRegDateInput('firstname', 'father_spouse_name', 'regdate');
                                                    });

                                                    document.getElementById('agegroup').addEventListener('input', function() {
                                                        handleAgeGroupInput('firstname', 'dob', 'regdate', 'agegroup');
                                                    });

                                                    function handleRadioClick(firstNameId, errorId, radioElement) {
                                                        var firstNameInput = document.getElementById(firstNameId).value.trim();
                                                        if (firstNameInput === '') {
                                                            window.location.href = '#firstname';
                                                            document.getElementById('firstname').focus();
                                                            radioElement.checked = false;
                                                        }
                                                    }

                                                    function handleDateOfBirthInput(firstNameId, inputFieldId, dobId) {
                                                        var firstNameInput = document.getElementById(firstNameId).value.trim();
                                                        var fatherSpouseNameInput = document.getElementById(inputFieldId).value.trim();

                                                        if (firstNameInput === '' || fatherSpouseNameInput === '') {
                                                            window.location.href = firstNameInput === '' ? '#firstname' : '#father_spouse_name';
                                                            document.getElementById(firstNameInput === '' ? 'firstname' : 'father_spouse_name').focus();
                                                            document.getElementById(dobId).value = ''; // Clear the date of birth input
                                                        } else {
                                                            var pattern = /^[a-zA-Z\s]+$/;
                                                            if (!pattern.test(fatherSpouseNameInput)) {
                                                                document.getElementById('father_spouse_name-error').textContent =
                                                                    'Father/Spouse Name must contain only alphabetic characters and spaces.';
                                                                document.getElementById(dobId).value = ''; // Clear the date of birth input
                                                            } else {
                                                                document.getElementById('father_spouse_name-error').textContent = '';
                                                            }
                                                        }
                                                    }

                                                    function handleRegDateInput(firstNameId, inputFieldId, regdateId) {
                                                        var firstNameInput = document.getElementById(firstNameId).value.trim();
                                                        var fatherSpouseNameInput = document.getElementById(inputFieldId).value.trim();
                                                        var dobInput = document.getElementById('dob').value.trim();

                                                        if (firstNameInput === '' || fatherSpouseNameInput === '' || dobInput === '') {
                                                            window.location.href = firstNameInput === '' ? '#firstname' : '#father_spouse_name';
                                                            document.getElementById(firstNameInput === '' ? 'firstname' : 'father_spouse_name').focus();
                                                            document.getElementById(regdateId).value = ''; // Clear the registration date input
                                                        } else {
                                                            var pattern = /^[a-zA-Z\s]+$/;
                                                            if (!pattern.test(fatherSpouseNameInput)) {
                                                                document.getElementById('father_spouse_name-error').textContent =
                                                                    'Father/Spouse Name must contain only alphabetic characters and spaces.';
                                                                document.getElementById(regdateId).value = ''; // Clear the registration date input
                                                            } else {
                                                                document.getElementById('father_spouse_name-error').textContent = '';
                                                            }
                                                        }
                                                    }

                                                    function handleAgeGroupInput(firstNameId, dobId, regdateId, agegroupId) {
                                                        var firstNameInput = document.getElementById(firstNameId).value.trim();
                                                        var dobInput = document.getElementById(dobId).value.trim();
                                                        var regdateInput = document.getElementById(regdateId).value.trim();

                                                        if (firstNameInput === '' || dobInput === '' || regdateInput === '') {
                                                            window.location.href = firstNameInput === '' ? '#firstname' : (dobInput === '' ? '#dob' : '#regdate');
                                                            document.getElementById(firstNameInput === '' ? 'firstname' : (dobInput === '' ? 'dob' : 'regdate'))
                                                                .focus();
                                                            document.getElementById(agegroupId).value = ''; // Clear the age group input
                                                        } else {
                                                            // Additional validation if needed for age group
                                                        }
                                                    }
                                                </script>
                                            </div>
                                            <div class="form-holder form-holder-2">
                                                <p class="urdu-text" style="padding-top: 45px;">اپنی عمر کی حد بتائیں
                                                </p>
                                            </div>
                                        </div>
                                        <div class="form-row" style="margin-top:-14px;">
                                            <div id="radio">
                                                <label for="gender" class="required">Source of Travel: (ٹرانسپورٹ کا
                                                    ذریعہ)</label>
                                                <input type="radio" id="travel_own" name="vehicle" value="own"
                                                    autocomplete="off"
                                                    {{ isset($travelFromDatabase) && $travelFromDatabase === 'own' ? 'checked' : '' }}>
                                                Own Vehicle
                                                <input type="radio" id="travel_public" name="vehicle"
                                                    value="public" autocomplete="off"
                                                    {{ isset($travelFromDatabase) && $travelFromDatabase === 'public' ? 'checked' : '' }}>
                                                Public Transport
                                            </div>
                                        </div>
                                        <div class="form-row" style="margin-top:-14px;">
                                            <div class="form-holder form-holder-2" id="vehicleDropdown"
                                                style="display: none;">
                                                <select class="form-control" id="vehiclelist_ownlist"
                                                    name="vehicle_own" required>
                                                    <option value="" selected>Select Vehicle</option>
                                                    @foreach (App\Models\Vehicle::all() as $key => $value)
                                                        @if ($value->type == 'own')
                                                            <option value="{{ $value->id }}"
                                                                data-document="{{ $value->document }}">
                                                                {{ $value->name }}
                                                            </option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                                <div id="licensecheck" style="display: none;">
                                                    <label for="" class="required">Attach your license:
                                                        (لائسنس لگائیں)</label>
                                                    <input type="file" name="license" id="license"
                                                        class="form-control" style="border-radius: 2px solid black;"
                                                        style="display: none;" onchange="validateFile(event, this)"
                                                        accept=".png,.jpg,.jpeg,.pdf">
                                                </div>
                                                <p class="urdu-text">اپنا ٹرانسپورٹ کا ذریعہ بتائیں</p>
                                            </div>
                                        </div>
                                        <div class="form-row" style="margin-top:-14px;">
                                            <div class="form-holder form-holder-2" id="vehiclepublicDropdown"
                                                style="display: none;">
                                                <select class="form-control" id="vehiclelist_public"
                                                    name="vehicle_pulic">
                                                    <option value="" selected>Select Vehicle</option>

                                                    @foreach (App\Models\Vehicle::all() as $key => $value)
                                                        @if ($value->type == 'public')
                                                            <option value="{{ $value->id }}"
                                                                data-document="{{ $value->document }}">
                                                                {{ $value->name }}
                                                            </option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                                <p class="urdu-text">اپنا ٹرانسپورٹ کا ذریعہ بتائیں</p>
                                            </div>
                                        </div>
                                        <script>
                                            document.querySelectorAll('input[name="vehicle"]').forEach(function(radio) {
                                                radio.addEventListener('change', function() {
                                                    if (this.value === 'own') {
                                                        document.getElementById('vehicleDropdown').style.display = 'block';
                                                        document.getElementById('vehiclepublicDropdown').style.display = 'none';
                                                        document.getElementById('licensecheck').style.display = 'block';
                                                        document.getElementById('license').style.display = 'block';
                                                    } else if (this.value === 'public') {
                                                        document.getElementById('vehicleDropdown').style.display = 'none';
                                                        document.getElementById('vehiclepublicDropdown').style.display = 'block';
                                                        document.getElementById('licensecheck').style.display = 'none';
                                                        document.getElementById('license').style.display = 'none';
                                                        document.getElementById('license').value = '';
                                                    }
                                                });
                                            });

                                            // Add onchange event listener to the vehicle dropdown
                                            document.getElementById('vehiclelist_ownlist').addEventListener('change', function() {
                                                var selectedOption = this.options[this.selectedIndex];
                                                var documentType = selectedOption.getAttribute('data-document');
                                                var licenseInput = document.getElementById('licensecheck');
                                                if (documentType === 'required') {
                                                    licenseInput.style.display = 'block';
                                                } else {
                                                    licenseInput.style.display = 'none';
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
                                        {{-- <div class="form-row" style="margin-top:-14px;">
                                            <div class="form-holder form-holder-2">
                                                <label for="aprovince" class="required">Province: (صوبہ)</label>
                                                <select class="form-control" id="aprovince" name="province" required onchange="saveToDraftPwdpinfos('province', this.value)">
                                                    @foreach (App\Models\Province::all() as $key => $value)
                                                    @if (auth()->user()->hasRole('serviceprovider'))
                                                    @if (auth()->user()->province == $value->id)
                                                    <option {{ (auth()->user()->province) == $value->id ? 'selected' : '' }} value="{{ $value->id }}">
                                                        {{ $value->name }}
                                                    </option>
                                                    @endif
                                                    @else
                                                    <option value="">Select Province</option>
                                                    @if ($pwdpinfos != null)
                                                    @if ($pwdpinfos->province == $value->id)
                                                    <option {{ ($pwdpinfos->province) == $value->id ? 'selected' : '' }} value="{{ $value->id }}">
                                                        {{ $value->name }}
                                                    </option>
                                                    @else
                                                    @if ($value->id == 1)
                                                    <option value="{{ $value->id }}">{{ $value->name }}
                                                    </option>
                                                    @else
                                                    <option value="{{ $value->id }}">{{ $value->name }}
                                                    </option>
                                                    @endif
                                                    @endif
                                                    @endif
                                                    @endif
                                                    @endforeach
                                                </select>
                                                <p class="urdu-text">اپنا صوبہ بتائیں</p>
                                            </div>
                                        </div> --}}

                                        <div class="form-row" style="margin-top:-14px;">
                                            <div class="form-holder form-holder-2">
                                                <label for="aprovince" class="required">Province: (صوبہ)</label>
                                                <select class="form-control" id="aprovince" name="province" required
                                                    onchange="saveToDraftPwdpinfos('province', this.value)">
                                                    <option value="">Select Province</option>
                                                    @foreach (App\Models\Province::all() as $value)
                                                        <option value="{{ $value->id }}"
                                                            {{ optional($pwdpinfos)->province == $value->id ? 'selected' : '' }}>
                                                            {{ $value->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <p class="urdu-text">اپنا صوبہ بتائیں</p>
                                            </div>
                                        </div>

                                        <div class="form-row" style="margin-top:-14px;">
                                            <div class="form-holder form-holder-2">
                                                {{-- <label for="adistrict" class="required">District of Domicile:
                                                    (ڈومیسائل کے مطابق ضلع)</label>
                                                @if (auth()->user()->hasRole('serviceprovider'))
                                                    <select class="form-control" name="district" required
                                                        onchange="saveToDraftPwdpinfos('district', this.value)">
                                                        @foreach (App\Models\Bdistrict::all() as $key => $value)
                                                            <option
                                                                {{ auth()->user()->district == $value->id ? 'selected' : '' }}
                                                                value="{{ $value->id }}">
                                                                {{ $value->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                @else
                                                    <select class="form-control" id="adistrict" name="district"
                                                        required
                                                        onchange="saveToDraftPwdpinfos('district', this.value)">
                                                    </select>
                                                @endif
                                                <p class="urdu-text">اپنے ضلع کا ڈومیسائل بتائیں</p> --}}
                                                <label for="adistrict" class="required">District of Domicile:
                                                    (ڈومیسائل کے مطابق ضلع)</label>
                                                <select class="form-control" id="adistrict" name="district" required
                                                    onchange="saveToDraftPwdpinfos('district', this.value)">
                                                    <option value="">Select District</option>
                                                    @foreach (App\Models\Bdistrict::all() as $value)
                                                        <option value="{{ $value->id }}"
                                                            {{ optional($pwdpinfos)->district == $value->id ? 'selected' : '' }}>
                                                            {{ $value->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                <p class="urdu-text">اپنے ضلع کا ڈومیسائل بتائیں</p>

                                                <script>
                                                    radioButtons.forEach(function(relationshipId) {
                                                        var relationshipElement = document.getElementById(relationshipId);
                                                        relationshipElement.addEventListener('click', function() {
                                                            handleRadioClick('firstname', relationshipElement);
                                                        });
                                                    });

                                                    ['maleGender', 'femaleGender', 'transgenderGender'].forEach(function(genderId) {
                                                        var genderElement = document.getElementById(genderId);
                                                        genderElement.addEventListener('click', function() {
                                                            handleRadioClick('firstname', genderElement);
                                                        });
                                                    });

                                                    document.getElementById('dob').addEventListener('input', function() {
                                                        handleDateOfBirthInput('firstname', 'father_spouse_name', 'dob');
                                                    });

                                                    document.getElementById('regdate').addEventListener('input', function() {
                                                        handleRegDateInput('firstname', 'father_spouse_name', 'regdate');
                                                    });

                                                    document.getElementById('agegroup').addEventListener('input', function() {
                                                        handleAgeGroupInput('firstname', 'dob', 'regdate', 'agegroup');
                                                    });

                                                    document.getElementById('aprovince').addEventListener('input', function() {
                                                        handleProvinceInput('firstname', 'dob', 'regdate', 'agegroup', 'aprovince');
                                                    });

                                                    function handleRadioClick(firstNameId, errorId, radioElement) {
                                                        var firstNameInput = document.getElementById(firstNameId).value.trim();

                                                        if (firstNameInput === '') {
                                                            window.location.href = '#firstname';
                                                            document.getElementById('firstname').focus();
                                                            radioElement.checked = false;
                                                        } else {
                                                            // Additional validation if needed for the radio click
                                                        }
                                                    }

                                                    function handleDateOfBirthInput(firstNameId, inputFieldId, dobId) {
                                                        var firstNameInput = document.getElementById(firstNameId).value.trim();
                                                        var fatherSpouseNameInput = document.getElementById(inputFieldId).value.trim();

                                                        if (firstNameInput === '' || fatherSpouseNameInput === '') {
                                                            window.location.href = firstNameInput === '' ? '#firstname' : '#father_spouse_name';
                                                            document.getElementById(firstNameInput === '' ? 'firstname' : 'father_spouse_name').focus();
                                                            document.getElementById(dobId).value = ''; // Clear the date of birth input
                                                        } else {
                                                            var pattern = /^[a-zA-Z\s]+$/;
                                                            if (!pattern.test(fatherSpouseNameInput)) {
                                                                document.getElementById('father_spouse_name-error').textContent =
                                                                    'Father/Spouse Name must contain only alphabetic characters and spaces.';
                                                                document.getElementById(dobId).value = ''; // Clear the date of birth input
                                                            } else {
                                                                document.getElementById('father_spouse_name-error').textContent = '';
                                                            }
                                                        }
                                                    }

                                                    function handleRegDateInput(firstNameId, inputFieldId, regdateId) {
                                                        var firstNameInput = document.getElementById(firstNameId).value.trim();
                                                        var fatherSpouseNameInput = document.getElementById(inputFieldId).value.trim();
                                                        var dobInput = document.getElementById('dob').value.trim();

                                                        if (firstNameInput === '' || fatherSpouseNameInput === '' || dobInput === '') {
                                                            window.location.href = firstNameInput === '' ? '#firstname' : '#father_spouse_name';
                                                            document.getElementById(firstNameInput === '' ? 'firstname' : 'father_spouse_name').focus();
                                                            document.getElementById(regdateId).value = ''; // Clear the registration date input
                                                        } else {
                                                            var pattern = /^[a-zA-Z\s]+$/;
                                                            if (!pattern.test(fatherSpouseNameInput)) {
                                                                document.getElementById('father_spouse_name-error').textContent =
                                                                    'Father/Spouse Name must contain only alphabetic characters and spaces.';
                                                                document.getElementById(regdateId).value = ''; // Clear the registration date input
                                                            } else {
                                                                document.getElementById('father_spouse_name-error').textContent = '';
                                                            }
                                                        }
                                                    }

                                                    function handleAgeGroupInput(firstNameId, dobId, regdateId, agegroupId) {
                                                        var firstNameInput = document.getElementById(firstNameId).value.trim();
                                                        var fatherSpouseNameInput = document.getElementById('father_spouse_name').value.trim();
                                                        var dobInput = document.getElementById(dobId).value.trim();
                                                        var regdateInput = document.getElementById(regdateId).value.trim();

                                                        if (firstNameInput === '' || fatherSpouseNameInput === '' || dobInput === '' || regdateInput === '') {
                                                            window.location.href = firstNameInput === '' ? '#firstname' : '#father_spouse_name';
                                                            document.getElementById(firstNameInput === '' ? 'firstname' : 'father_spouse_name').focus();
                                                            document.getElementById(agegroupId).value = ''; // Clear the age group input
                                                        } else {
                                                            // Additional validation if needed for age group
                                                        }
                                                    }

                                                    function handleProvinceInput(firstNameId, dobId, regdateId, agegroupId, provinceId) {

                                                        var firstNameInput = document.getElementById(firstNameId).value.trim();
                                                        var fatherSpouseNameInput = document.getElementById('father_spouse_name').value.trim();
                                                        var dobInput = document.getElementById(dobId).value.trim();
                                                        var regdateInput = document.getElementById(regdateId).value.trim();
                                                        var agegroupInput = document.getElementById(agegroupId).value.trim();

                                                        if (firstNameInput === '' || fatherSpouseNameInput === '' || dobInput === '' || regdateInput === '' ||
                                                            agegroupInput === '') {
                                                            window.location.href = firstNameInput === '' ? '#firstname' : '#father_spouse_name';
                                                            document.getElementById(firstNameInput === '' ? 'firstname' : 'father_spouse_name').focus();
                                                            document.getElementById(provinceId).value = ''; // Clear the province input
                                                        } else {
                                                            // Additional validation if needed for province
                                                        }
                                                    }
                                                </script>
                                            </div>
                                        </div>

                                        {{-- <div class="form-row" style="margin-top:-14px;">
                                            <div class="form-holder form-holder-2">
                                                <label for="tehsil" class="required">Tehsil: (تحصیل)</label>
                                                @if (auth()->user()->hasRole('serviceprovider'))
                                                    <select class="form-control" name="tehsil" id="tehsil"
                                                        required onchange="saveToDraftPwdpinfos('tehsil', this.value)">
                                                        <option value="">Select Your Tehsil</option>
                                                        @foreach (DB::table('btehsils')->get() as $key => $value)
                                                            @if (auth()->user()->district == $value->bdistricts_id)
                                                                <option value="{{ $value->id }}">
                                                                    {{ $value->name }}
                                                                </option>
                                                            @endif
                                                        @endforeach
                                                    </select>
                                                @else
                                                    <select class="form-control" id="aboard" name="tehsil"
                                                        required onchange="saveToDraftPwdpinfos('tehsil', this.value)">
                                                    </select>
                                                @endif
                                                <p class="urdu-text">اپنی تحصیل بتائیں</p>
                                            </div>
                                        </div> --}}

                                        <div class="form-row" style="margin-top:-14px;">
                                            <div class="form-holder form-holder-2">
                                                <label for="tehsil" class="required mt-2">Tehsil: (تحصیل)</label>
                                                <select class="form-control" id="tehsil" name="tehsil" required
                                                    onchange="saveToDraftPwdpinfos('tehsil', this.value)">
                                                    <option value="">Select Tehsil</option>
                                                </select>
                                                <p class="urdu-text">اپنی تحصیل بتائیں</p>
                                            </div>
                                        </div>

<script>
document.getElementById('adistrict').addEventListener('change', function() {
    let districtId = this.value;
    let tehsilDropdown = document.getElementById('tehsil');
    let savedTehsilId = "{{ optional($pwdpinfos)->tehsil }}";

    tehsilDropdown.innerHTML = '<option value="">Loading...</option>';

    if (districtId) {
        fetch('/api/tehsils/' + districtId, {
            method: 'GET',
            headers: {
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            tehsilDropdown.innerHTML = '<option value="">Select Tehsil</option>';
            if (data.success === 'Getting Tehsils' && data.tehsils && data.tehsils.length > 0) {
                data.tehsils.forEach(tehsil => {
                    let option = document.createElement('option');
                    option.value = tehsil.id;
                    option.textContent = tehsil.name;
                    if (savedTehsilId == tehsil.id) {
                        option.selected = true;
                    }
                    tehsilDropdown.appendChild(option);
                });
            } else {
                tehsilDropdown.innerHTML = '<option value="">No Tehsils Available</option>';
            }
        })
        .catch(error => {
            console.error("Error fetching tehsils:", error);
            tehsilDropdown.innerHTML = '<option value="">Error loading Tehsils</option>';
        });
    } else {
        tehsilDropdown.innerHTML = '<option value="">Select Tehsil</option>';
    }
});

window.addEventListener('DOMContentLoaded', function() {
    const districtValue = document.getElementById('adistrict').value;
    console.log('District value on load:', districtValue);
    if (districtValue) {
        document.getElementById('adistrict').dispatchEvent(new Event('change'));
    }
});
</script>


                                        <div class="form-row" style="margin-top:-14px;">
                                            <div class="form-holder form-holder-2">
                                                <label for="qualification" class="required">Qualification: (تعلیمی
                                                    قابلیت )</label>
                                                <select type="text" name="qualification" id="qualification"
                                                    class="form-control" autocomplete="off"
                                                    value="{{ old('qualification') ?? ($pwdpinfos == null ? '' : $pwdpinfos->qualification) }}"
                                                    required
                                                    onchange="saveToDraftPwdpinfos('qualification', this.value)">
                                                    <option value="" disabled selected>Please Select any option
                                                    </option>

                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->qualification == '18 years' ? 'selected' : '') }}
                                                        value="18 years">18 years</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->qualification == '16 years' ? 'selected' : '') }}
                                                        value="16 years">16 years</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->qualification == '14 years' ? 'selected' : '') }}
                                                        value="14 years">14 years</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->qualification == '12 years' ? 'selected' : '') }}
                                                        value="12 years">12 years</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->qualification == '10 years' ? 'selected' : '') }}
                                                        value="10 years">10 years</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->qualification == '8 years' ? 'selected' : '') }}
                                                        value="8 years">8 years</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->qualification == '5 years' ? 'selected' : '') }}
                                                        value="5 years">5 years</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->qualification == '4 years' ? 'selected' : '') }}
                                                        value="4 years">4 years</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->qualification == '3 years' ? 'selected' : '') }}
                                                        value="3 years">3 years</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->qualification == '2 years' ? 'selected' : '') }}
                                                        value="2 years">2 years</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->qualification == '1 years' ? 'selected' : '') }}
                                                        value="1 years">1 years</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->qualification == 'Prep' ? 'selected' : '') }}
                                                        value="Prep">Prep</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->qualification == 'Nursery' ? 'selected' : '') }}
                                                        value="Nursery">Nursery</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->qualification == 'None' ? 'selected' : '') }}
                                                        value="None">None</option>
                                                </select>

                                                <p class="urdu-text">اپنی تعلیمی قابلیت بتائیں</p>
                                                <script>
                                                    radioButtons.forEach(function(relationshipId) {
                                                        var relationshipElement = document.getElementById(relationshipId);
                                                        relationshipElement.addEventListener('click', function() {
                                                            handleRadioClick('firstname', relationshipElement);
                                                        });
                                                    });

                                                    ['maleGender', 'femaleGender', 'transgenderGender'].forEach(function(genderId) {
                                                        var genderElement = document.getElementById(genderId);
                                                        genderElement.addEventListener('click', function() {
                                                            handleRadioClick('firstname', genderElement);
                                                        });
                                                    });

                                                    document.getElementById('dob').addEventListener('click', function() {
                                                        handleDateOfBirthInput('firstname', 'father_spouse_name', 'dob');
                                                    });

                                                    document.getElementById('regdate').addEventListener('click', function() {
                                                        handleRegDateInput('firstname', 'father_spouse_name', 'regdate');
                                                    });

                                                    document.getElementById('agegroup').addEventListener('click', function() {
                                                        handleAgeGroupInput('firstname', 'dob', 'regdate', 'agegroup');
                                                    });

                                                    document.getElementById('aprovince').addEventListener('click', function() {
                                                        handleProvinceInput('firstname', 'dob', 'regdate', 'agegroup', 'aprovince');
                                                    });

                                                    document.getElementById('qualification').addEventListener('click', function() {
                                                        handleQualificationInput('firstname', 'dob', 'regdate', 'agegroup', 'aprovince', 'qualification');
                                                    });

                                                    function handleRadioClick(firstNameId, errorId, radioElement) {
                                                        var firstNameInput = document.getElementById('firstname').value.trim();
                                                        if (firstNameInput === '') {
                                                            window.location.href = '#firstname';
                                                            document.getElementById('firstname').focus();
                                                            radioElement.checked = false;
                                                        } else {
                                                            var pattern = /^[a-zA-Z\s]+$/;
                                                            document.getElementById(errorId).textContent = '';
                                                            radioElement.setCustomValidity('');

                                                        }
                                                    }

                                                    function handleDateOfBirthInput(firstNameId, errorId, inputFieldId, dobId) {
                                                        var firstNameInput = document.getElementById(firstNameId).value.trim();
                                                        var fatherSpouseNameInput = document.getElementById(inputFieldId).value.trim();

                                                        if (firstNameInput === '' || fatherSpouseNameInput === '') {
                                                            window.location.href = firstNameInput === '' ? '#firstname' : '#father_spouse_name';
                                                            document.getElementById(firstNameInput === '' ? 'firstname' : 'father_spouse_name').focus();
                                                            document.getElementById(dobId).value = ''; // Clear the date of birth input
                                                        } else {
                                                            var pattern = /^[a-zA-Z\s]+$/;
                                                            if (!pattern.test(fatherSpouseNameInput)) {
                                                                document.getElementById('father_spouse_name-error').textContent =
                                                                    'Father/Spouse Name must contain only alphabetic characters and spaces.';
                                                                document.getElementById(dobId).value = ''; // Clear the date of birth input
                                                            } else {
                                                                document.getElementById('father_spouse_name-error').textContent = '';
                                                            }
                                                        }
                                                    }


                                                    function handleRegDateInput(firstNameId, errorId, inputFieldId, regdateId) {
                                                        var firstNameInput = document.getElementById(firstNameId).value.trim();
                                                        var fatherSpouseNameInput = document.getElementById(inputFieldId).value.trim();
                                                        var dobInput = document.getElementById('dob').value.trim();

                                                        if (firstNameInput === '' || fatherSpouseNameInput === '' || dobInput === '') {
                                                            window.location.href = firstNameInput === '' ? '#firstname' : (fatherSpouseNameInput === '' ?
                                                                '#father_spouse_name' : '#dob');
                                                            document.getElementById(firstNameInput === '' ? 'firstname' : (fatherSpouseNameInput === '' ?
                                                                'father_spouse_name' : 'dob')).focus();
                                                            document.getElementById(regdateId).value = ''; // Clear the registration date input
                                                        } else {
                                                            var pattern = /^[a-zA-Z\s]+$/;
                                                            if (!pattern.test(fatherSpouseNameInput)) {
                                                                document.getElementById('father_spouse_name-error').textContent =
                                                                    'Father/Spouse Name must contain only alphabetic characters and spaces.';
                                                                document.getElementById(regdateId).value = ''; // Clear the registration date input
                                                            } else {
                                                                document.getElementById('father_spouse_name-error').textContent = '';
                                                            }
                                                        }
                                                    }


                                                    function handleAgeGroupInput(firstNameId, errorId, dobId, regdateId, agegroupId) {
                                                        var firstNameInput = document.getElementById(firstNameId).value.trim();
                                                        var fatherSpouseNameInput = document.getElementById('father_spouse_name').value.trim();
                                                        var dobInput = document.getElementById(dobId).value.trim();
                                                        var regdateInput = document.getElementById(regdateId).value.trim();

                                                        if (firstNameInput === '' || fatherSpouseNameInput === '' || dobInput === '' || regdateInput === '') {
                                                            window.location.href = firstNameInput === '' ? '#firstname' : (fatherSpouseNameInput === '' ?
                                                                '#father_spouse_name' : (dobInput === '' ? '#dob' : '#regdate'));
                                                            document.getElementById(firstNameInput === '' ? 'firstname' : (fatherSpouseNameInput === '' ?
                                                                'father_spouse_name' : (dobInput === '' ? 'dob' : 'regdate'))).focus();
                                                            document.getElementById(agegroupId).value = ''; // Clear the age group input
                                                        } else {
                                                            // Additional validation if needed for age group
                                                        }
                                                    }


                                                    function handleProvinceInput(firstNameId, errorId, dobId, regdateId, agegroupId, provinceId) {
                                                        var firstNameInput = document.getElementById(firstNameId).value.trim();
                                                        var fatherSpouseNameInput = document.getElementById('father_spouse_name').value.trim();
                                                        var dobInput = document.getElementById(dobId).value.trim();
                                                        var regdateInput = document.getElementById(regdateId).value.trim();
                                                        var agegroupInput = document.getElementById(agegroupId).value.trim();

                                                        if (firstNameInput === '' || fatherSpouseNameInput === '' || dobInput === '' || regdateInput === '' ||
                                                            agegroupInput === '') {
                                                            window.location.href = firstNameInput === '' ? '#firstname' : (fatherSpouseNameInput === '' ?
                                                                '#father_spouse_name' : (dobInput === '' ? '#dob' : (regdateInput === '' ? '#regdate' :
                                                                    '#agegroup')));
                                                            document.getElementById(firstNameInput === '' ? 'firstname' : (fatherSpouseNameInput === '' ?
                                                                'father_spouse_name' : (dobInput === '' ? 'dob' : (regdateInput === '' ? 'regdate' :
                                                                    'agegroup')))).focus();
                                                            document.getElementById(provinceId).value = ''; // Clear the province input
                                                        } else {
                                                            // Additional validation if needed for province
                                                        }
                                                    }


                                                    function handleQualificationInput(firstNameId, errorId, dobId, regdateId, agegroupId, provinceId, qualificationId) {
                                                        var firstNameInput = document.getElementById(firstNameId).value.trim();
                                                        var fatherSpouseNameInput = document.getElementById('father_spouse_name').value.trim();
                                                        var dobInput = document.getElementById(dobId).value.trim();
                                                        var regdateInput = document.getElementById(regdateId).value.trim();
                                                        var agegroupInput = document.getElementById(agegroupId).value.trim();
                                                        var provinceInput = document.getElementById(provinceId).value.trim();

                                                        if (firstNameInput === '' || fatherSpouseNameInput === '' || dobInput === '' || regdateInput === '' ||
                                                            agegroupInput === '' || provinceInput === '') {
                                                            window.location.href = firstNameInput === '' ? '#firstname' : (fatherSpouseNameInput === '' ?
                                                                '#father_spouse_name' : (dobInput === '' ? '#dob' : (regdateInput === '' ? '#regdate' : (
                                                                    agegroupInput === '' ? '#agegroup' : '#province'))));
                                                            document.getElementById(firstNameInput === '' ? 'firstname' : (fatherSpouseNameInput === '' ?
                                                                'father_spouse_name' : (dobInput === '' ? 'dob' : (regdateInput === '' ? 'regdate' : (
                                                                    agegroupInput === '' ? 'agegroup' : 'province'))))).focus();
                                                            document.getElementById(qualificationId).value = ''; // Clear the qualification input
                                                        } else {
                                                            // Additional validation if needed for qualification
                                                        }
                                                    }
                                                </script>



                                            </div>

                                        </div>

                                        <div class="form-row" style="margin-top:-14px;">
                                            <div class="form-holder form-holder-2">
                                                <label for="maritalstatus" class="pink">Marital Status:(ازدواجی
                                                    حیثیت)</label>
                                                <select name="maritalstatus" id="maritalstatus" class="form-control"
                                                    autocomplete="off"
                                                    value="{{ old('maritalstatus') ?? ($pwdpinfos == null ? '' : $pwdpinfos->maritalstatus) }}"
                                                    required
                                                    onchange="saveToDraftPwdpinfos('maritalstatus', this.value)">
                                                    <option selected disabled>Please Select any option</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->maritalstatus == 'Single' ? 'selected' : '') }}
                                                        value="Single">Single</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->maritalstatus == 'Married' ? 'selected' : '') }}
                                                        value="Married">Married</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->maritalstatus == 'Widow' ? 'selected' : '') }}
                                                        value="Widow">Widow</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->maritalstatus == 'Divorced' ? 'selected' : '') }}
                                                        value="Divorced">Divorced</option>
                                                </select>
                                                <p class="urdu-text">اپنی ازدواجی حیثیت بتائیں</p>
                                            </div>
                                        </div>

                                        <script>
                                            radioButtons.forEach(function(relationshipId) {
                                                var relationshipElement = document.getElementById(relationshipId);
                                                relationshipElement.addEventListener('click', function() {
                                                    handleRadioClick('firstname', relationshipElement);
                                                });
                                            });

                                            ['maleGender', 'femaleGender', 'transgenderGender'].forEach(function(genderId) {
                                                var genderElement = document.getElementById(genderId);
                                                genderElement.addEventListener('click', function() {
                                                    handleRadioClick('firstname', genderElement);
                                                });
                                            });

                                            document.getElementById('dob').addEventListener('input', function() {
                                                handleDateOfBirthInput('firstname', 'father_spouse_name', 'dob');
                                            });

                                            document.getElementById('regdate').addEventListener('input', function() {
                                                handleRegDateInput('firstname', 'father_spouse_name', 'regdate');
                                            });

                                            document.getElementById('agegroup').addEventListener('input', function() {
                                                handleAgeGroupInput('firstname', 'dob', 'regdate', 'agegroup');
                                            });

                                            document.getElementById('aprovince').addEventListener('input', function() {
                                                handleProvinceInput('firstname', 'dob', 'regdate', 'agegroup', 'aprovince');
                                            });

                                            document.getElementById('qualification').addEventListener('input', function() {
                                                handleQualificationInput('firstname', 'dob', 'regdate', 'agegroup', 'aprovince', 'qualification');
                                            });

                                            document.getElementById('maritalstatus').addEventListener('input', function() {
                                                handleMaritalStatusInput('firstname', 'dob', 'regdate', 'agegroup', 'aprovince', 'qualification',
                                                    'maritalstatus');
                                            });

                                            function handleRadioClick(firstNameId, errorId, radioElement) {
                                                var firstNameInput = document.getElementById(firstNameId).value.trim();

                                                if (firstNameInput === '') {
                                                    window.location.href = '#firstname';
                                                    document.getElementById('firstname').focus();
                                                    radioElement.checked = false;
                                                } else {
                                                    document.getElementById(errorId).textContent = '';
                                                    radioElement.setCustomValidity('');
                                                }
                                            }


                                            function handleDateOfBirthInput(firstNameId, errorId, inputFieldId, dobId) {
                                                var firstNameInput = document.getElementById(firstNameId).value.trim();
                                                var fatherSpouseNameInput = document.getElementById(inputFieldId).value.trim();

                                                if (firstNameInput === '' || fatherSpouseNameInput === '') {
                                                    window.location.href = firstNameInput === '' ? '#firstname' : '#father_spouse_name';
                                                    document.getElementById(firstNameInput === '' ? 'firstname' : 'father_spouse_name').focus();
                                                    document.getElementById(dobId).value = ''; // Clear the date of birth input
                                                } else {
                                                    var pattern = /^[a-zA-Z\s]+$/;
                                                    if (!pattern.test(fatherSpouseNameInput)) {
                                                        document.getElementById('father_spouse_name-error').textContent =
                                                            'Father/Spouse Name must contain only alphabetic characters and spaces.';
                                                        document.getElementById(dobId).value = ''; // Clear the date of birth input
                                                    } else {
                                                        document.getElementById('father_spouse_name-error').textContent = '';
                                                    }
                                                }
                                            }


                                            function handleRegDateInput(firstNameId, errorId, inputFieldId, regdateId) {
                                                var firstNameInput = document.getElementById(firstNameId).value.trim();
                                                var fatherSpouseNameInput = document.getElementById(inputFieldId).value.trim();
                                                var dobInput = document.getElementById('dob').value.trim();

                                                if (firstNameInput === '' || fatherSpouseNameInput === '' || dobInput === '') {
                                                    window.location.href = firstNameInput === '' ? '#firstname' : (fatherSpouseNameInput === '' ?
                                                        '#father_spouse_name' : '#dob');
                                                    document.getElementById(firstNameInput === '' ? 'firstname' : (fatherSpouseNameInput === '' ?
                                                        'father_spouse_name' : 'dob')).focus();
                                                    document.getElementById(regdateId).value = ''; // Clear the registration date input
                                                } else {
                                                    var pattern = /^[a-zA-Z\s]+$/;
                                                    if (!pattern.test(fatherSpouseNameInput)) {
                                                        document.getElementById('father_spouse_name-error').textContent =
                                                            'Father/Spouse Name must contain only alphabetic characters and spaces.';
                                                        document.getElementById(regdateId).value = ''; // Clear the registration date input
                                                    } else {
                                                        document.getElementById('father_spouse_name-error').textContent = '';
                                                    }
                                                }
                                            }


                                            function handleAgeGroupInput(firstNameId, errorId, dobId, regdateId, agegroupId) {
                                                var firstNameInput = document.getElementById(firstNameId).value.trim();
                                                var fatherSpouseNameInput = document.getElementById('father_spouse_name').value.trim();
                                                var dobInput = document.getElementById(dobId).value.trim();
                                                var regdateInput = document.getElementById(regdateId).value.trim();

                                                if (firstNameInput === '' || fatherSpouseNameInput === '' || dobInput === '' || regdateInput === '') {
                                                    window.location.href = firstNameInput === '' ? '#firstname' : (fatherSpouseNameInput === '' ?
                                                        '#father_spouse_name' : (dobInput === '' ? '#dob' : '#regdate'));
                                                    document.getElementById(firstNameInput === '' ? 'firstname' : (fatherSpouseNameInput === '' ?
                                                        'father_spouse_name' : (dobInput === '' ? 'dob' : 'regdate'))).focus();
                                                    document.getElementById(agegroupId).value = ''; // Clear the age group input
                                                } else {
                                                    // Additional validation if needed for age group
                                                }
                                            }


                                            function handleProvinceInput(firstNameId, errorId, dobId, regdateId, agegroupId, provinceId) {
                                                var firstNameInput = document.getElementById(firstNameId).value.trim();
                                                var fatherSpouseNameInput = document.getElementById('father_spouse_name').value.trim();
                                                var dobInput = document.getElementById(dobId).value.trim();
                                                var regdateInput = document.getElementById(regdateId).value.trim();
                                                var agegroupInput = document.getElementById(agegroupId).value.trim();

                                                if (firstNameInput === '' || fatherSpouseNameInput === '' || dobInput === '' || regdateInput === '' ||
                                                    agegroupInput === '') {
                                                    window.location.href = firstNameInput === '' ? '#firstname' : (fatherSpouseNameInput === '' ?
                                                        '#father_spouse_name' : (dobInput === '' ? '#dob' : (regdateInput === '' ? '#regdate' :
                                                            '#agegroup')));
                                                    document.getElementById(firstNameInput === '' ? 'firstname' : (fatherSpouseNameInput === '' ?
                                                        'father_spouse_name' : (dobInput === '' ? 'dob' : (regdateInput === '' ? 'regdate' :
                                                            'agegroup')))).focus();
                                                    document.getElementById(provinceId).value = ''; // Clear the province input
                                                } else {
                                                    // Additional validation if needed for province
                                                }
                                            }


                                            function handleQualificationInput(firstNameId, errorId, dobId, regdateId, agegroupId, provinceId, qualificationId) {
                                                var firstNameInput = document.getElementById(firstNameId).value.trim();
                                                var fatherSpouseNameInput = document.getElementById('father_spouse_name').value.trim();
                                                var dobInput = document.getElementById(dobId).value.trim();
                                                var regdateInput = document.getElementById(regdateId).value.trim();
                                                var agegroupInput = document.getElementById(agegroupId).value.trim();
                                                var provinceInput = document.getElementById(provinceId).value.trim();

                                                if (firstNameInput === '' || fatherSpouseNameInput === '' || dobInput === '' || regdateInput === '' ||
                                                    agegroupInput === '' || provinceInput === '') {
                                                    window.location.href = firstNameInput === '' ? '#firstname' : (fatherSpouseNameInput === '' ?
                                                        '#father_spouse_name' : (dobInput === '' ? '#dob' : (regdateInput === '' ? '#regdate' : (
                                                            agegroupInput === '' ? '#agegroup' : '#province'))));
                                                    document.getElementById(firstNameInput === '' ? 'firstname' : (fatherSpouseNameInput === '' ?
                                                        'father_spouse_name' : (dobInput === '' ? 'dob' : (regdateInput === '' ? 'regdate' : (
                                                            agegroupInput === '' ? 'agegroup' : 'province'))))).focus();
                                                    document.getElementById(qualificationId).value = ''; // Clear the qualification input
                                                } else {
                                                    // Additional validation if needed for qualification
                                                }
                                            }

                                            function handleMaritalStatusInput(firstNameId, errorId, dobId, regdateId, agegroupId, provinceId, qualificationId,
                                                maritalstatusId) {
                                                var firstNameInput = document.getElementById(firstNameId).value.trim();
                                                var fatherSpouseNameInput = document.getElementById('father_spouse_name').value.trim();
                                                var dobInput = document.getElementById(dobId).value.trim();
                                                var regdateInput = document.getElementById(regdateId).value.trim();
                                                var agegroupInput = document.getElementById(agegroupId).value.trim();
                                                var provinceInput = document.getElementById(provinceId).value.trim();
                                                var qualificationInput = document.getElementById(qualificationId).value.trim();

                                                if (firstNameInput === '' || fatherSpouseNameInput === '' || dobInput === '' || regdateInput === '' ||
                                                    agegroupInput === '' || provinceInput === '' || qualificationInput === '') {
                                                    window.location.href = firstNameInput === '' ? '#firstname' : (fatherSpouseNameInput === '' ?
                                                        '#father_spouse_name' : (dobInput === '' ? '#dob' : (regdateInput === '' ? '#regdate' : (
                                                            agegroupInput === '' ? '#agegroup' : (provinceInput === '' ? '#province' :
                                                                '#qualification')))));
                                                    document.getElementById(firstNameInput === '' ? 'firstname' : (fatherSpouseNameInput === '' ?
                                                        'father_spouse_name' : (dobInput === '' ? 'dob' : (regdateInput === '' ? 'regdate' : (
                                                            agegroupInput === '' ? 'agegroup' : (provinceInput === '' ? 'province' :
                                                                'qualification')))))).focus();
                                                    document.getElementById(maritalstatusId).value = ''; // Clear the marital status input
                                                } else {
                                                    // Additional validation if needed for marital status
                                                }
                                            }
                                        </script>


                                        <div class="form-row" style="margin-top:-14px;">
                                            <div class="form-holder form-holder-2">
                                                <label for="depfamily" class="required">No. of dependent family:
                                                    (انحصار کنندہ)</label>
                                                <select name="depfamily" id="depfamily" class="form-control"
                                                    autocomplete="off"
                                                    value="{{ old('depfamily') ?? ($pwdpinfos == null ? '' : $pwdpinfos->depfamily) }}"
                                                    required onchange="saveToDraftPwdpinfos('depfamily', this.value)">
                                                    <option disabled selected>Please Select any option
                                                    </option>

                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->depfamily == '0' ? 'selected' : '') }}
                                                        value="0">0</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->depfamily == '1' ? 'selected' : '') }}
                                                        value="1">1</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->depfamily == '2' ? 'selected' : '') }}
                                                        value="2">2</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->depfamily == '3' ? 'selected' : '') }}
                                                        value="3">3</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->depfamily == '4' ? 'selected' : '') }}
                                                        value="4">4</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->depfamily == '5' ? 'selected' : '') }}
                                                        value="5">5</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->depfamily == '6' ? 'selected' : '') }}
                                                        value="6">6</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->depfamily == '7' ? 'selected' : '') }}
                                                        value="7">7</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->depfamily == '8' ? 'selected' : '') }}
                                                        value="8">8</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->depfamily == '9' ? 'selected' : '') }}
                                                        value="9">9</option>
                                                    <option
                                                        {{ $pwdpinfos == null ? '' : ($pwdpinfos->depfamily == '10' ? 'selected' : '') }}
                                                        value="10">10</option>

                                                </select>
                                                <p class="urdu-text">منحصر خاندان کی تعداد بتائیں</p>

                                                <script>
                                                    document.getElementById('depfamily').addEventListener('click', function() {
                                                        var maritalStatusInput = document.getElementById('maritalstatus');
                                                        var maritalStatus = maritalStatusInput.value.trim();

                                                        console.log('maritalStatus:', maritalStatus);

                                                        if (maritalStatus === '') {
                                                            maritalStatusInput.style.border = '2px solid red';
                                                            this.value = '';
                                                            // Remove the redirection for debugging purposes
                                                            // window.location.href = '#maritalstatus';
                                                            maritalStatusInput.focus();
                                                            return;
                                                        }

                                                        maritalStatusInput.style.border = '';
                                                    });
                                                </script>





                                                <div class="form-row" style="margin-top:-14px;">
                                                    <div class="form-holder form-holder-2">
                                                        <label for="religion" class="required">Religion:
                                                            (مزہب)</label>
                                                        <select name="religion" id="religion" class="form-control"
                                                            autocomplete="off"
                                                            value="{{ old('religion') ?? ($pwdpinfos == null ? '' : $pwdpinfos->religion) }}"
                                                            required
                                                            onchange="saveToDraftPwdpinfos('religion', this.value)">
                                                            <option value="" selected disabled>Please Select any
                                                                option
                                                            </option>
                                                            <option
                                                                {{ $pwdpinfos == null ? '' : ($pwdpinfos->religion == 'Muslim' ? 'selected' : '') }}
                                                                value="Muslim">Muslim
                                                            </option>
                                                            <option
                                                                {{ $pwdpinfos == null ? '' : ($pwdpinfos->religion == 'Non-Muslim' ? 'selected' : '') }}
                                                                value="Non-Muslim">Non-Muslim
                                                            </option>
                                                            <option
                                                                {{ $pwdpinfos == null ? '' : ($pwdpinfos->religion == 'Christian' ? 'selected' : '') }}
                                                                value="Christian">Christian
                                                            </option>
                                                        </select>
                                                        <p class="urdu-text">اپنا مذہب بتائیں</p>
                                                        <script>
                                                            document.getElementById('religion').addEventListener('click', function() {
                                                                var depfamilyInput = document.getElementById('depfamily');
                                                                var maritalStatusInput = document.getElementById('maritalstatus');

                                                                var depfamily = depfamilyInput.value.trim();
                                                                var maritalStatus = maritalStatusInput.value.trim();

                                                                if (depfamily === '') {
                                                                    depfamilyInput.style.border = '2px solid red';

                                                                    window.location.href = '#depfamily';
                                                                    depfamilyInput.focus();

                                                                    return;
                                                                }

                                                                depfamilyInput.style.border = '';

                                                                if (maritalStatus === '') {
                                                                    maritalStatusInput.style.border = '2px solid red';

                                                                    window.location.href = '#maritalstatus';
                                                                    maritalStatusInput.focus();

                                                                    return;
                                                                }

                                                                maritalStatusInput.style.border = '';

                                                                // Continue with your logic for the Dependent Family and Marital Status fields
                                                                // ...
                                                            });
                                                        </script>


                                                    </div>
                                                </div>
                                                <div class="form-row" style="margin-top:-14px;">
                                                    <div class="form-holder form-holder-2">
                                                        <label for="typeofd" class="required">Type of Disability:
                                                            (معزوری کی
                                                            اقسام)</label>
                                                        <select class="form-control" id="typeofd" name="typeofd"
                                                            required
                                                            onchange="saveToDraftPwdpinfos('typeofd', this.value)">
                                                            <option value="">Select Type of Disability</option>
                                                            @foreach (App\Models\Mso_type::all() as $key => $value)
                                                                <option value="{{ $value->id }}"
                                                                    {{ $pwdpinfos == null ? '' : ($value->id == $pwdpinfos->typeofd ? 'selected' : '') }}>
                                                                    {{ $value->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <p class="urdu-text">معذوری کی قسم بتائیں</p>
                                                        <script>
                                                            document.getElementById('typeofd').addEventListener('click', function() {
                                                                var religionInput = document.getElementById('religion');
                                                                var depfamilyInput = document.getElementById('depfamily');
                                                                var maritalStatusInput = document.getElementById('maritalstatus');

                                                                var religion = religionInput.value.trim();
                                                                var depfamily = depfamilyInput.value.trim();
                                                                var maritalStatus = maritalStatusInput.value.trim();

                                                                if (religion === '') {
                                                                    religionInput.style.border = '2px solid red';
                                                                    this.value = ''; // Reset the value if needed
                                                                    window.location.href = '#religion';
                                                                    religionInput.focus();
                                                                    return;
                                                                }

                                                                if (depfamily === '') {
                                                                    depfamilyInput.style.border = '2px solid red';
                                                                    this.value = ''; // Reset the value if needed
                                                                    window.location.href = '#depfamily';
                                                                    depfamilyInput.focus();
                                                                    return;
                                                                }

                                                                if (maritalStatus === '') {
                                                                    maritalStatusInput.style.border = '2px solid red';
                                                                    this.value = ''; // Reset the value if needed
                                                                    window.location.href = '#maritalstatus';
                                                                    maritalStatusInput.focus();
                                                                    return;
                                                                }

                                                                // If all fields are filled, remove the red borders
                                                                religionInput.style.border = '';
                                                                depfamilyInput.style.border = '';
                                                                maritalStatusInput.style.border = '';

                                                                // Continue with your logic for the 'typeofd' field
                                                                // ...
                                                            });
                                                        </script>



                                                    </div>
                                                </div>
                                                <div class="form-row" style="margin-top:-14px;">
                                                    <div class="form-holder form-holder-2">
                                                        <label for="causeofd" class="required">Cause of Disability:
                                                            (معزوری کی
                                                            وجہ) </label>
                                                        <select class="form-control" id="causeofd" name="causeofd"
                                                            required
                                                            onchange="saveToDraftPwdpinfos('causeofd', this.value)">
                                                            <option value="">Select Cause of Disability</option>
                                                            @foreach (App\Models\Causeofd::all() as $key => $value)
                                                                <option value="{{ $value->id }}"
                                                                    {{ $pwdpinfos == null ? '' : ($value->id == $pwdpinfos->causeofd ? 'selected' : '') }}>

                                                                    {{ $value->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <p class="urdu-text">معذوری کی وجہ بتائیں</p>
                                                        <script>
                                                            document.getElementById('causeofd').addEventListener('click', function() {
                                                                var fields = ['religion', 'depfamily', 'typeofd', 'maritalstatus'];
                                                                var isError = false;

                                                                fields.forEach(function(field) {
                                                                    var input = document.getElementById(field);
                                                                    var value = input.value.trim();

                                                                    if (value === '') {
                                                                        input.style.border = '2px solid red';
                                                                        isError = true;
                                                                        window.location.href = '#' + field;
                                                                        input.focus();
                                                                    } else {
                                                                        input.style.border = '';
                                                                    }
                                                                });

                                                                if (!isError) {
                                                                    // Continue with your logic for the 'causeofd' field
                                                                    // ...
                                                                }
                                                            });
                                                        </script>
                                                    </div>
                                                </div>
                                                <div class="form-row" style="margin-top:-14px;">
                                                    <div class="form-holder form-holder-2">
                                                        <label for="paddress" class="required">Permanent Address:
                                                            (مستقل
                                                            پتہ)</label>
                                                        <input type="text" required
                                                            placeholder="house no, street, city" class="form-control"
                                                            id="paddress" name="paddress" autocomplete="off"
                                                            value="{{ old('paddress') ?? ($pwdpinfos == null ? '' : $pwdpinfos->paddress) }}"
                                                            onchange="saveToDraftPwdpinfos('paddress', this.value)">
                                                        <span><i class="zmdi zmdi-pin"></i></span>
                                                        <p class="urdu-text">اپنا مستقل پتہ بتائیں</p>
                                                        <script>
                                                            document.getElementById('paddress').addEventListener('click', function() {
                                                                var fields = ['religion', 'depfamily', 'typeofd', 'causeofd', 'maritalstatus'];
                                                                var isError = false;

                                                                fields.forEach(function(field) {
                                                                    var input = document.getElementById(field);
                                                                    var value = input.value.trim();

                                                                    if (value === '') {
                                                                        input.style.border = '2px solid red';
                                                                        isError = true;
                                                                        window.location.href = '#' + field;
                                                                        input.focus();
                                                                    } else {
                                                                        input.style.border = '';
                                                                    }
                                                                });

                                                                if (!isError) {
                                                                    // Continue with your logic for the 'paddress' field
                                                                    // ...
                                                                }
                                                            });
                                                        </script>


                                                    </div>
                                                </div>
                                                <div class="form-row" style="margin-top:-14px;">
                                                    <div class="form-holder form-holder-2">
                                                        <label for="ppaddress" class="required">Present Address:
                                                            (موجودہ
                                                            پتہ)</label>
                                                        <input type="text" required
                                                            placeholder="house no, street, city" class="form-control"
                                                            id="ppaddress" name="ppaddress" autocomplete="off"
                                                            value="{{ old('ppaddress') ?? ($pwdpinfos == null ? '' : $pwdpinfos->ppaddress) }}"
                                                            onchange="saveToDraftPwdpinfos('ppaddress', this.value)">
                                                        <span><i class="zmdi zmdi-pin"></i></span>
                                                        <p class="urdu-text">اپنا موجودہ پتہ بتائیں</p>
                                                        <script>
                                                            document.getElementById('ppaddress').addEventListener('click', function() {
                                                                var permanentad = document.getElementById('paddress').value.trim();


                                                                if (permanentad === '') {

                                                                    this.value = '';

                                                                    window.location.href = '#paddress';
                                                                    document.getElementById('paddress').focus();
                                                                    return;

                                                                }

                                                            });
                                                        </script>
                                                    </div>
                                                </div>
                                                <div class="form-row" style="margin-top:-14px;">
                                                    <div class="form-holder form-holder-2">
                                                        <label for="nationality" class="required">Nationality:
                                                            (قومیت)</label>
                                                        <select for="nationality" name="nationality" id="nationality"
                                                            class="form-control" autocomplete="off"
                                                            value="{{ old('nationality') ?? ($pwdpinfos == null ? '' : $pwdpinfos->nationality) }}"
                                                            required
                                                            onchange="saveToDraftPwdpinfos('nationality', this.value)">
                                                            <option selected disabled>Select any option</option>
                                                            <option
                                                                {{ $pwdpinfos == null ? '' : ($pwdpinfos->nationality == 'Pakistani' ? 'selected' : '') }}
                                                                value="Pakistani">Pakistani</option>
                                                            <option
                                                                {{ $pwdpinfos == null ? '' : ($pwdpinfos->nationality == 'Double Pakistani and Other' ? 'selected' : '') }}
                                                                value="Double Pakistani and Other">Double Pakistani and
                                                                Other
                                                            </option>
                                                        </select>
                                                        <p class="urdu-text">اپنی قومیت بتائیں</p>
                                                        <script>
                                                            document.getElementById('nationality').addEventListener('click', function() {
                                                                var permanent = document.getElementById('paddress').value.trim();
                                                                var present = document.getElementById('ppaddress').value.trim();

                                                                if (permanent === '' || present === '') {
                                                                    this.value = '';

                                                                    window.location.href = permanent === '' ? '#paddress' : '#ppaddress';
                                                                    document.getElementById(permanent === '' ? 'paddress' : 'ppaddress').focus();

                                                                    return;
                                                                }



                                                            });
                                                        </script>

                                                    </div>
                                                </div>

                                                <div class="form-row" style="margin-top:-14px;">
                                                    <div class="form-holder form-holder-3">
                                                        <label for="phone" class="required">Phone Number: (موبائل
                                                            نمبر)</label>
                                                        @auth
                                                            <input type="text" maxlength="11" pattern="[0-9]{11}"
                                                                placeholder="Start with '0' without space/dash (03xxxxxxxxx)"
                                                                class="form-control" id="phone" required
                                                                name="phone" autocomplete="off"
                                                                value="{{ $users->phoneno }}" readonly>
                                                            <small style="color: #fff">Enter your Cell Number with '0'
                                                                (03xx)
                                                                for
                                                                Further Correspondence </small>
                                                        @endauth
                                                    </div>
                                                    <div class="form-holder form-holder-3">
                                                        <p class="urdu-text" style="padding-top: 45px;">
                                                            مزید خط و کتابت کے لیے صفر کے ساتھ اپنا سیل نمبر درج کریں۔
                                                        </p>
                                                    </div>
                                                </div>
                                                <div class="form-row" style="margin-top:-14px;">
                                                    <div class="form-holder form-holder-3">
                                                        <label for="phone">Instructions: </label>
                                                    </div>
                                                    <div class="form-holder form-holder-3"
                                                        style="padding-left: auto;">
                                                        <audio controls style="width: 300px; height:40px;"
                                                            class="mb-2">
                                                            <source src="{{ asset('assets/audio/step01.mp3') }}"
                                                                type="audio/mp3">
                                                            Your browser does not support the audio element.
                                                        </audio>
                                                    </div>
                                                </div>
                                                @csrf

                                                <div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </section>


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

                                <!-- SECTION 2 -->

                                <h2>
                                    <span class="step-icon"><i class="zmdi zmdi-check"></i></span>
                                    <span class="step-text">2: &nbsp Education</span>
                                </h2>

                                <section>
                                    <div class="inner">

                                        <div class="form-row" style="margin-top:-14px;">


                                            <div class="form-holder form-holder-2">
                                                <label for="edudetail" style="text-align:center"
                                                    class="required">Education Detail</label>
                                            </div>
                                        </div>

                                        <div id="educationForm" class="radio">
                                            <h1>Do you have any education? (کیا آپ کے پاس کوئی تعلیم ہے )</h1>
                                            <label>
                                                <input type="radio" name="education" value="yes"
                                                    onclick="showTable()" {{ $educationDataExists ? 'checked' : '' }}>
                                                Yes (ہاں)
                                            </label>
                                            <label>
                                                <input type="radio" name="education" value="no"
                                                    onclick="redirectToNextPage()">
                                                No (نہيں)
                                            </label>
                                        </div>

                                        <div id="educationTable" class="panel panel-header" style="display:none">
                                            <div class="table-responsive" style="width: 100%; overflow:scroll;">

                                                <table id="test-table" class="row table table-condensed">
                                                    <thead>
                                                        <tr class="col-md-12">
                                                            <th class="required">Degrees(ڈگری)</th>
                                                            <th class="required">Name of Board/Institute (بورڈ)</th>
                                                            <th class="required">Subject (مضامین)</th>
                                                            <th class="required">Grade (گریڈ) </th>
                                                            <th class="required">Year (سال)</th>
                                                            <th>Delete</th>
                                                        </tr>

                                                    </thead>

                                                    @php
                                                        // print_r($pwdpinfos->degreename);
                                                        $degreenames =
                                                            $pwdpinfos == null
                                                                ? []
                                                                : json_decode($pwdpinfos->degreename);
                                                        $uniNames =
                                                            $pwdpinfos == null ? [] : json_decode($pwdpinfos->uniname);
                                                        $majorsubs =
                                                            $pwdpinfos == null ? [] : json_decode($pwdpinfos->majorsub);
                                                        $grades =
                                                            $pwdpinfos == null ? [] : json_decode($pwdpinfos->grade);
                                                        $year =
                                                            $pwdpinfos == null
                                                                ? []
                                                                : json_decode($pwdpinfos->passingyear);
                                                        $row = 0;
                                                        if ($degreenames == null) {
                                                            $degreenames = ['null'];
                                                            $grades = ['null'];
                                                            $majorsubs = ['null'];
                                                            $uniNames = ['null'];
                                                            $year = ['null'];
                                                        }
                                                    @endphp
                                                    <input type="hidden" name="id"
                                                        value="{{ $id }}">
                                                    <tbody id="test-body">
                                                        @foreach ($degreenames as $key => $value1)
                                                            <tr id="row0">
                                                                @php
                                                                    $row++;
                                                                @endphp

                                                                <td>
                                                                    <select style="color: black" class="form-control"
                                                                        id='degreename[]' name='degreename[]'>
                                                                        <option value="" selected>
                                                                            Please select Degree Name</option>

                                                                        @foreach (App\Models\Degreename::all() as $key1 => $value)
                                                                            <option style="color: black"
                                                                                value="{{ $value->id }}"
                                                                                {{ $value1 == $value->id ? 'selected' : '' }}>
                                                                                {{ $value->name }}
                                                                                </>
                                                                        @endforeach
                                                                    </select>
                                                                </td>

                                                                <td>
                                                                    <select style="color: black" class="form-control"
                                                                        id='uniname[]' name='uniname[]'>
                                                                        <option value="" selected>
                                                                            Please select Uni Name</option>
                                                                        @foreach (App\Models\Uniname::all() as $key1 => $value)
                                                                            <option style="color: black"
                                                                                value="{{ $value->id }}"
                                                                                {{ $uniNames[$key] == $value->id ? 'selected' : '' }}>
                                                                                {{ $value->name }}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                </td>

                                                                <td>
                                                                    <select style="color: black" class="form-control"
                                                                        id='majorsub[]' name='majorsub[]'>
                                                                        <option value="" selected>
                                                                            Please select Major subject</option>
                                                                        @foreach (App\Models\Majorsub::all() as $key1 => $value)
                                                                            <option style="color: black"
                                                                                value="{{ $value->id }}"
                                                                                {{ $majorsubs[$key] == $value->id ? 'selected' : '' }}>
                                                                                {{ $value->name }}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                </td>

                                                                <td>
                                                                    <select style="color: black" class="form-control"
                                                                        id='grade[]' name='grade[]'>
                                                                        <option value="" selected>
                                                                            Please select Grade</option>
                                                                        @foreach (App\Models\Grade::all() as $key1 => $value)
                                                                            <option style="color: black"
                                                                                value="{{ $value->id }}"
                                                                                {{ $grades[$key] == $value->id ? 'selected' : '' }}>
                                                                                {{ $value->name }}
                                                                            </option>
                                                                        @endforeach
                                                                    </select>
                                                                </td>


                                                                <td>
                                                                    <input name='passingyear[]' type='date'
                                                                        class='' style="color: black"
                                                                        value="{{ $year[$key] }}" />
                                                                </td>

                                                                <td>
                                                                    <button type="button"
                                                                        class="btn btn-default delete-row"
                                                                        class='form-control input-md'>Delete</button>
                                                                </td>
                                                            </tr>
                                                        @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                            <input id='add-row' class="button button1" type='button'
                                                value='Add More Education' />
                                        </div>
                                        <div class="form-row" style="margin-top:-14px;">
                                            <div class="form-holder form-holder-3">
                                                <label for="phone" class="required">Instructions: </label>
                                            </div>
                                            <div class="form-holder form-holder-3">
                                                <audio controls style="width: 300px; height:40px;" class="mb-2">
                                                    <source src="{{ asset('assets/audio/step02.mp3') }}"
                                                        type="audio/mp3">
                                                    Your browser does not support the audio element.
                                                </audio>
                                            </div>
                                        </div>

                                    </div>

                                </section>

                                <!-- SECTION 3 -->
                                <h2>
                                    <span class="step-icon"><i class="zmdi zmdi-check"></i></span>
                                    <span class="step-text">3: &nbsp Experience</span>
                                </h2>
                                <section>

                                    <div class="inner">


                                        <div class="form-row" style="margin-top:-14px;">


                                            <div class="form-holder form-holder-2">
                                                <label for="edudetail" style="text-align:center"
                                                    class="required">Experience Detail</label>
                                            </div>
                                        </div>


                                        <div id="JobForm" class="radio">
                                            <h1>Do you have any Job Experiences? (کیا آپ کو ملازمت کا کوئی تجربہ ہے؟ )
                                            </h1>
                                            <label>
                                                <input type="radio" name="JobExp" value="yes"
                                                    onclick="showTable2()"
                                                    {{ $experienceDataExists ? 'checked' : '' }}>
                                                Yes (ہاں)
                                            </label>
                                            <label>
                                                <input type="radio" name="JobExp" value="no"
                                                    onclick="redirectToNextPage2()" {{-- {{ !$experienceDataExists ? 'checked' : '' }} --}}>
                                                No (نہيں)
                                            </label>
                                        </div>

                                        <div id="JobTable" class="panel panel-header" style="display:none">
                                            <div class="panel panel-footer">
                                                <div>
                                                    <div class="table-responsive">
                                                        <table id="test-table1" class="table table-condensed">
                                                            <thead>
                                                                <tr>
                                                                    <th class="required">Name of Institute (ادارہ)</th>
                                                                    <th class="required">Job Type (نوکری قسم)</th>
                                                                    <th class="required">Designation (عہدہ) </th>
                                                                    <th class="required">Post Held From: (تاریح) </th>
                                                                    <th class="required">Post Held To: (تاریح) </th>
                                                                    <th>Delete</th>
                                                                </tr>
                                                            </thead>

                                                            @php
                                                                $companynames =
                                                                    $pwdpinfos == null
                                                                        ? []
                                                                        : json_decode($pwdpinfos->companyname);
                                                                $jobtypes =
                                                                    $pwdpinfos == null
                                                                        ? []
                                                                        : json_decode($pwdpinfos->jobtype);
                                                                $designations =
                                                                    $pwdpinfos == null
                                                                        ? []
                                                                        : json_decode($pwdpinfos->designation);
                                                                $jobfrom =
                                                                    $pwdpinfos == null
                                                                        ? []
                                                                        : json_decode($pwdpinfos->jobfrom);
                                                                $jobto =
                                                                    $pwdpinfos == null
                                                                        ? []
                                                                        : json_decode($pwdpinfos->jobto);
                                                                $row1 = 0;

                                                                if ($companynames == null) {
                                                                    $companynames = [''];
                                                                    $jobtypes = [''];
                                                                    $designations = [''];
                                                                    $jobfrom = [''];
                                                                    $jobto = [''];
                                                                }
                                                            @endphp

                                                            <tbody id="test-body1">
                                                                @foreach ($companynames as $key => $value1)
                                                                    <tr id="row1">
                                                                        @php
                                                                            $row1++;
                                                                        @endphp
                                                                        <td>
                                                                            <input style="color: black"
                                                                                name='companyname[]'
                                                                                value="{{ $value1 }}"
                                                                                class='form-control' />

                                                                        </td>

                                                                        <td>

                                                                            <input style="color: black"
                                                                                name='jobtype[]' type='text'
                                                                                class='form-control input-md'
                                                                                value="{{ $jobtypes[$key] }}" />
                                                                        </td>

                                                                        <td>
                                                                            <input style="color: black"
                                                                                name='designation[]'
                                                                                value="{{ $designations[$key] }}"
                                                                                type='text'
                                                                                class='form-control input-md' />
                                                                        </td>

                                                                        <td>
                                                                            <input style="color: black"
                                                                                name='jobfrom[]'
                                                                                value="{{ $jobfrom[$key] }}"
                                                                                type='date'
                                                                                class='form-control input-md'
                                                                                style="color: black" />
                                                                        </td>

                                                                        <td>
                                                                            <input style="color: black" name='jobto[]'
                                                                                value="{{ $jobto[$key] }}"
                                                                                type='date'
                                                                                class='form-control input-md'
                                                                                style="color: black" />
                                                                        </td>
                                                                        <td>
                                                                            <input style="color: black"
                                                                                class='delete-row1 btn btn-default'
                                                                                type='button' value='Delete' />
                                                                        </td>
                                                                    </tr>
                                                                @endforeach

                                                            </tbody>
                                                        </table>


                                                        <input id='add-row1' class="button button1" type='button'
                                                            value='Add More Experience' />
                                                    </div>

                                                    <div class="form-row" style="margin-top: 10px;">
                                                        <div class="form-holder form-holder-2">
                                                            <label for="achivements"
                                                                class="required">Experience(Number of
                                                                years):(تجربہ)</label>
                                                            <input type="text"
                                                                placeholder="Please enter experience in years"
                                                                class="form-control input-step-2" id="experience"
                                                                name="experience" aria-describedby="choicesHelp"
                                                                value="{{ old('pwdpjob2s.experience', $pwdpinfos->experience ?? '') }}"
                                                                onchange="saveToDraftPwdpinfos('experience', this.value)" />
                                                        </div>
                                                    </div>

                                                    <div class="form-row" style="margin-top: -14px;">
                                                        <div class="form-holder form-holder-2">
                                                            <label for="achivements" class="required">Achivements:
                                                                (کامیابیاں)</label>
                                                            <input type="text"
                                                                placeholder="Please enter detail of Achivements"
                                                                class="form-control input-step-2" id="achivements"
                                                                name="achivements" aria-describedby="choicesHelp"
                                                                value="{{ old('pwdpjob2s.achivements', $pwdpinfos->achivements ?? '') }}"
                                                                onchange="saveToDraftPwdpinfos('achivements', this.value)" />
                                                        </div>
                                                    </div>

                                                    <div class="form-row" style="margin-top: -14px;">
                                                        <div class="form-holder form-holder-2">
                                                            <label for="suitablejob" class="required">Job for which
                                                                you consider yourself fit: (موزوں نوکری)</label>
                                                            <input type="text"
                                                                placeholder="Job name for which you consider yourself fit"
                                                                class="form-control input-step-2" id="suitablejob"
                                                                name="suitablejob" aria-describedby="choicesHelp"
                                                                value="{{ old('pwdpjob2s.suitablejob', $pwdpinfos->suitablejob ?? '') }}"
                                                                onchange="saveToDraftPwdpinfos('suitablejob', this.value)" />
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-row" style="margin-top:-14px;">
                                            <div class="form-holder form-holder-3">
                                                <label for="phone">Instructions: </label>
                                            </div>
                                            <div class="form-holder form-holder-3" style="padding-left: auto;">
                                                <audio controls style="width: 300px; height:40px;" class="mb-2">
                                                    <source src="{{ asset('assets/audio/step03.mp3') }}"
                                                        type="audio/mp3">
                                                    Your browser does not support the audio element.
                                                </audio>
                                            </div>
                                        </div>
                                </section>

                                <!-- SECTION 4 -->
                                <h2>
                                    <span class="step-icon"><i class="zmdi zmdi-check"></i></span>
                                    <span class="step-text">4: &nbsp Files</span>
                                </h2>
                                <section>

                                    <body style="background: #fff;">
                                        <div class="form-row" style="margin-top:-14px;">
                                            <div class="form-holder">
                                                <label class="required">Choose any one Option to upload?</label>
                                                <select id="listProducts">
                                                    <option value="" required selected>Select one
                                                        option</option>
                                                    <option>Upload Document Through Camera</option>
                                                    <option>Upload Document Through Browse</option>
                                                </select>
                                            </div>
                                            <div class="form-row">
                                                <div class="form-holder form-holder-3">
                                                    <label for="phone">Instructions: </label>
                                                </div>
                                                <div class="form-holder form-holder-3" style="padding-left: auto;">
                                                    <audio controls style="width: 300px; height:40px;" class="mb-2">
                                                        <source src="{{ asset('assets/audio/step04.mp3') }}"
                                                            type="audio/mp3">
                                                        Your browser does not support the audio element.
                                                    </audio>
                                                </div>
                                            </div>
                                        </div>

                                        <p align="center">
                                            <button type="submit" class="button button1"
                                                onclick="clicked()">Submit</button>
                                        </p>
                                    </body>

                            </div>
                    </div>
                    <div>
                        </section>


                    </div>
                </div>

            </div>
        </div>

        </form>
        <script src="/js/jquery-3.3.1.min.js"></script>
        <script src="/js/jquery.steps.js"></script>
        <script src="/js/serviceprovider.js"></script>
</body>

</html>
<script type="text/javascript">
    function clicked() {
        var listProducts = $('#listProducts').val();
        if (listProducts === '' || listProducts == null) {
            alert('Please Select Upload required document Option..!');
            return false;
        } else {
            if (confirm(
                    'I certify that the above particulars mentioned by me are correct. I undertake to inform the Manager, Employment Exchange / Lahore where my name is registered as disabled person, of any change in my postal address and profession. I further submit that I have neither APPLIED for registration nor am already registered under the Ordinance with any other employment Exchange / and shall not make any application in this respect to any other employment / Exchange without intimation to the Employment Exchange / to which the present application in being made.'
                )) {
                $('#findProducts').submit();

                // yourformelement.submit();
            } else {
                return false;
            }
        }
    }
</script>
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
    document.addEventListener("DOMContentLoaded", function() {
        var educationDataExists = {
            {
                $educationDataExists ? 'true' : 'false'
            }
        };
        var yesRadioButton = document.querySelector('input[name="education"][value="yes"]');
        var noRadioButton = document.querySelector('input[name="education"][value="no"]');
        var eduTableElement = document.getElementById('educationTable');
        var isYesAlreadySelected = yesRadioButton && yesRadioButton.checked;

        if (educationDataExists || isYesAlreadySelected) {
            if (yesRadioButton) {
                yesRadioButton.checked = true;
            }
            if (eduTableElement) {
                eduTableElement.style.display = 'block';
            }
        } else {
            if (eduTableElement) {
                eduTableElement.style.display = 'none';
            }
        }
    });

    function showTable() {
        var educationTableElement = document.getElementById('educationTable');
        educationTableElement.style.display = 'block';
    }

    function redirectToNextPage() {
        var educationTableElement = document.getElementById('educationTable');
        educationTableElement.style.display = 'none';
    }
</script>

<script>
    // Add row
    var row = @json($row);
    $(document).on("click", "#add-row", function() {
        var new_row = '<tr id="row' + row + '"><td><select style="color:black" name="degreename[]' + row +
            '" type="text" class="form-control"><option value="">Select Degree Name</option>@foreach (App\Models\Degreename::all() as $key => $value)<option value="{{ $value->id }}">{{ $value->name }}</option>@endforeach</select></td><td><select style="color:black"  name="uniname[]' +
            row +
            '" type="text" class="form-control"><option value="">Select Name of Board/Institute</option>@foreach (App\Models\Uniname::all() as $key => $value)<option value="{{ $value->id }}">{{ $value->name }}</option>@endforeach</select></td><td><select  style="color:black" name="majorsub[]' +
            row +
            '" type="text" class="form-control"><option value="">Select Major Subjects</option>@foreach (App\Models\Majorsub::all() as $key => $value)<option value="{{ $value->id }}">{{ $value->name }}</option>@endforeach</select></td><td><select style="color:black" name="grade[]' +
            row +
            '" type="text" class="form-control"><option value="">Select Grade</option>@foreach (App\Models\Grade::all() as $key => $value)<option value="{{ $value->id }}">{{ $value->name }}</option>@endforeach</select></td><td><input style="color:black" name="passingyear[]' +
            row +
            '" type="date" class="form-control" /></td><td><input style="color:black" class="delete-row btn btn-default"" type="button" value="Delete" /></td></tr>';
        $('#test-body').append(new_row);
        row++;
        return false;
    });

    // Remove criterion
    $(document).on("click", ".delete-row", function() {
        //  alert("deleting row#"+row);
        // alert(row);
        if (row > 1) {
            $(this).closest('tr').remove();
            row--;
        }
        return false;
    });
</script>


{{-- Job table script --}}
<script>
    document.addEventListener("DOMContentLoaded", function() {
        var experienceDataExists = {
            {
                $experienceDataExists ? 'true' : 'false'
            }
        };
        var yesRadioButton = document.querySelector('input[name="JobExp"][value="yes"]');
        var noRadioButton = document.querySelector('input[name="JobExp"][value="no"]');
        var jobTableElement = document.getElementById('JobTable');
        var isYesAlreadySelected = yesRadioButton && yesRadioButton.checked;

        if (experienceDataExists || isYesAlreadySelected) {
            if (yesRadioButton) {
                yesRadioButton.checked = true;
            }
            if (jobTableElement) {
                jobTableElement.style.display = 'block';
            }
        } else {
            if (noRadioButton) {
                noRadioButton.checked = true;
            }
            if (jobTableElement) {
                jobTableElement.style.display = 'none';
            }
        }
    });

    function showTable2() {
        var JobTableElement = document.getElementById('JobTable');
        JobTableElement.style.display = 'block';
    }

    function redirectToNextPage2() {
        var JobTableElement = document.getElementById('JobTable');
        JobTableElement.style.display = 'none';
    }
</script>

<script>
    // Add row
    var row1 = @json($row1);

    $(document).on("click", "#add-row1", function abc() {
        var new_row1 = '<tr id="row1' + row1 + '"><td><input style="color:black" name="companyname[]' + row1 +
            '" type="text" class="form-control" /></td><td><input style="color:black" name="jobtype[]' +
            row1 +
            '" type="text" class="form-control" /></td><td><input style="color:black" name="designation[]' +
            row1 +
            '" type="text" class="form-control" /></td><td><input  type="date" style="color:black" name="jobfrom[]' +
            row1 +
            '" type="text" class="form-control" /></td><td><input  type="date" style="color:black" name="jobto[]' +
            row1 +
            '" type="text" class="form-control" /></td><td><input  style="color:black" class="delete-row1 btn btn-default" type="button" value="Delete" /></td></tr>';

        $('#test-body1').append(new_row1);
        row1++;
        return false;
    });

    // Remove criterion
    $(document).on("click", ".delete-row1", function abc() {
        // alert(row1);
        if (row1 > 1) {
            $(this).closest('tr').remove();
            row1--;
        }

        return false;

    });
</script>

<script>
    $(document).ready(function() {
        $("#listProducts").change(function() {
            var url = $(this).children(":selected").text();
            //get the selected option value
            switch (url) {

                case "Upload Document Through Camera":
                    $("#findProducts").attr('action', "{!! route('pwddoc') !!}");
                    //changing action attribute of form to product.php
                    break;
                case "Upload Document Through Browse":
                    $("#findProducts").attr('action', "{!! route('servicepwdbrowse') !!}");
                    break;

                default:
                    $("#findProducts").attr('action', "{!! route('servicepwdbrowse') !!}");
            }
        });
    });
</script>



<script>
    function saveDraft(fieldName, value) {
        console.log(fieldName, value);
        var userId = '{{ auth()->id() }}';

        var data = {
            user_id: userId,
            field_name: fieldName,
            field_value: value,
            _token: '{{ csrf_token() }}'
        };

        $.ajax({
            url: "{{ url('draftuser') }}",
            type: 'POST',
            data: data,
            success: function(response) {
                console.log(response);
            },
            error: function(error) {
                console.error(error);
            }
        });
    }

    function handleFieldChange(event) {
        const fieldId = event.target.id; // Get the ID of the changed field
        const fieldValue = event.target.value; // Get the field's current value

        // Perform actions based on the field and its value:
        console.log(`Field ${fieldId} changed to: ${fieldValue}`);

        // Example: Check for email format when email field is changed:
        if (fieldId === 'firstname') {
            // Validate email format
        }

        // Example: Trigger validation for the entire form:
        if (validateForm()) {
            enableSubmitButton();
        } else {
            disableSubmitButton();
        }
    }

    $(document).ready(function() {
        const ac = document.getElementById("vendor");
        ac.style.display = "none";
        const ac1 = document.getElementById("vendor1");
        ac1.style.display = "none";
        $('#regdate').on('change', function() {
            ac.style.display = document.getElementById("regdate").value <= "2021-10-1" ? "block" :
                "none";
            ac1.style.display = document.getElementById("regdate").value <= "2021-10-1" ? "block" :
                "none";

            var userinput = document.getElementById("dob").value;
            var userinput2 = document.getElementById("regdate").value;
            var dob = new Date(userinput);
            var reg = new Date(userinput2);

            //calculate month difference from current date in time
            var month_diff = reg.getTime() - dob.getTime();

            //convert the calculated difference in date format
            var age_dt = new Date(month_diff);

            //extract year from date
            var year = age_dt.getUTCFullYear();

            //now calculate the age of the user
            var age = Math.abs(year - 1970);
            console.log(age);
            //display the calculated age
            return document.getElementById("result").innerHTML = +age + "years";

        });
    });
</script>

<script>
    $(document).ready(function() {
        var provinceDropdown = $('#aprovince');
        var districtDropdown = $('#adistrict');
        var boardDropdown = $('#aboard');

        // Initialize the province, selected district, and selected board values
        var province = "{{ $pwdpinfos->province ?? '' }}";
        var selectedDistrict = "{{ $pwdpinfos->district ?? '' }}";
        var selectedBoard = "{{ $pwdpinfos->tehsil ?? '' }}";

        // Set the initial value of the province dropdown
        provinceDropdown.val(province);

        // Trigger the change event to populate the district dropdown initially
        provinceDropdown.trigger('change');

        // Attach an event listener to the province dropdown
        provinceDropdown.on('change', function() {
            var province_id = this.value;

            $("#adistrict").html('');
            $.ajax({
                url: "{{ url('get-bdistricts-by-province') }}",
                type: "POST",
                data: {
                    province_id: province_id,
                    _token: '{{ csrf_token() }}'
                },
                dataType: 'json',
                success: function(result) {
                    districtDropdown.html('<option value="">Select District</option>');
                    $.each(result.bdistricts, function(key, value) {
                        var selected = (selectedDistrict == value.id) ? 'selected' :
                            '';
                        districtDropdown.append('<option value="' + value.id +
                            '" ' + selected + '>' +
                            value.name + '</option>');
                    });

                    // Update the board dropdown when the district changes
                    updateBoardDropdown();
                }
            });
        });

        // Attach an event listener to the district dropdown
        districtDropdown.on('change', function() {
            // Update the board dropdown when the district changes
            updateBoardDropdown();
        });

        // Function to update the board dropdown based on the selected district
        function updateBoardDropdown() {
            var bdistrict_id = districtDropdown.val();

            if (bdistrict_id) {
                $.ajax({
                    url: "{{ url('get-btehsils-by-bdistrict') }}",
                    type: "POST",
                    data: {
                        bdistrict_id: bdistrict_id,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function(result) {
                        boardDropdown.html('<option value="">Select Tehsil</option>');
                        $.each(result.mboards, function(key, value) {
                            var selected = (selectedBoard == value.id) ? 'selected' : '';
                            boardDropdown.append('<option value="' + value.id + '" ' +
                                selected + '>' +
                                value.name + '</option>');
                        });
                    }
                });
            } else {
                // If no district is selected, clear the board dropdown
                boardDropdown.html('<option value="">Select District First</option>');
            }
        }

        // Trigger the change event initially to populate the district and board dropdowns
        provinceDropdown.trigger('change');
    });
</script>

@csrf
