<x-app-layout>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      {{ __('')}}
    </h2>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
          <x-jet-welcome />
          @section('content')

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
          <script>
            window.addEventListener('pageshow', function(event) {
              var fileInputs = document.querySelectorAll('input[type="file"]');
              fileInputs.forEach(function(input) {
                input.value = '';
              });
            });
          </script>
          <!-- Mobile Specific Metas -->
          <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
          <!-- Font-->
          <link rel="stylesheet" type="text/css" href="/css/nunito-font.css">
          <link rel="stylesheet" type="text/css" href="/fonts/material-design-iconic-font/css/material-design-iconic-font.min.css">
          <!-- Main Style Css -->
          <link rel="stylesheet" href="/css/style.css" />
          <style>
            table,
            th,
            td {
              border: 1px solid white;
            }
          </style>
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
                    <form class="form-register" id="form-register" action="/index/{{$pwdpinfo->id}}" method="post" enctype="multipart/form-data">
                      @method ('patch')
                      <input type="hidden" name="id" value="{{$pwdpinfo->id}}" />
                      @csrf
                      <div id="form-total">

                        <!-- SECTION 1 -->
                        <h2>
                          <span class="step-icon"><i class="zmdi zmdi-check"></i></span>
                          <span class="step-text">Personal Information</span>
                        </h2>
                        <section>

                          {{-- Personal information --}}



                          <div class="inner">


                            <div class="form-row">

                              <div class="form-holder">
                                <label>Choose Profile Image</label>
                              </div>
                            </div>
                            <div class="form-row">
                              <div class="form-holder">
                                <input style="color: white;" type="file" name="image" id="profile" class="form-control" onchange="previewFile(this) ; validateFile(event , 'profile')" accept=".png,.jpg,.jpeg" />
                              </div>
                            </div>
                            <div class="form-row">
                              <div class="form-holder">
                                <img id="previewImg" alt="profile image" src="{{asset('/uploads/profileimg/'.$pwdpinfo->image)}}" style="max-width: 130px; margin-top: 20px;" />
                              </div>
                            </div>
                            <div class="form-row">
                              <div class="form-holder">
                                <label for="firstname">First Name:</label>
                                <input type="text" placeholder="Please enter your firstname" class="form-control" id="firstname" name="firstname" autocomplete="off" value="{{old('firstname') ?? $pwdpinfo->firstname}}">
                              </div>
                              <div class="form-holder">
                                <label for="lastname">Last Name:</label>
                                <input type="text" placeholder="Please enter your lastname" class="form-control" id="lastname" name="lastname" autocomplete="off" value="{{old('lastname') ?? $pwdpinfo->lastname}}">
                              </div>

                              <div class="form-row">
                                <div id="radio">

                                  <label for="fathername">relationship:</label>
                                  <br>
                                  <input type="radio" name="relationship" value="Father_Name" checked autocomplete="off" required>Father
                                  <br>
                                  <input type="radio" name="relationship" value="Spouse_Name" autocomplete="off" required> Spouse
                                </div>
                              </div>

                              <div class="form-holder">
                                <label for="spousename"> Name:</label>
                                <input type="text" placeholder="Please enter your spousename" class="form-control" id="father_spouse_name" name="father_spouse_name" autocomplete="off" value="{{old('father_spouse_name') ?? $pwdpinfo->father_spouse_name}}">
                              </div>
                            </div>
                            <div class="form-row">
                              <div id="radio">
                                <label for="gender">Gender:</label>

                                <input type="radio" name="gender" value="Male" checked autocomplete="off"> Male
                                <input type="radio" name="gender" value="Female" autocomplete="off"> Female
                                <input type="radio" name="gender" value="Transgender" autocomplete="off"> Transgender
                              </div>
                            </div>
                            <div class="form-row form-row-date">
                              <div class="form-holder form-holder-2">
                                <label for="cnic" class="special-label">CNIC:</label>
                                <input type="text" data-inputmask="'mask': '99999-9999999-9'" placeholder="XXXXXXXXXXXXX" name="cnic" required="" autocomplete="off" value="{{old('cnic') ?? $pwdpinfo->cnic}}" readonly>
                              </div>
                            </div>
                            <div class="form-row">
                              <div class="form-holder">
                                <label for="agegroup" class="special-label">Age Group:</label>
                                <select type="text" name="agegroup" id="agegroup" class="form-control" autocomplete="off" value="{{old('agegroup') ?? $pwdpinfo->agegroup}}">
                                  <option value="" selected disabled>Please Select your Age</option>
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
                              <label style="color: white;" for="dob">Date of Birth:</label>
                              <input type="date" placeholder="select date" class="form-control" id="dob" name="dob" autocomplete="off" value="{{old('dob') ?? $pwdpinfo->dob}}">
                            </div>

                            <div class="form-row">
                              <div class="form-holder form-holder-2">
                                <label for="qualification" class="special-label">Qualification:</label>
                                <select type="text" name="qualification" id="qualification" class="form-control" autocomplete="off" value="{{old('qualification') ?? $pwdpinfo->qualification}}">
                                  <option disabled selected>Please Select any option</option>
                                  <option {{ ($pwdpinfo->qualification) == '18 years' ? 'selected' : '' }} value="18 years">18 years</option>
                                  <option {{ ($pwdpinfo->qualification) == '16 years' ? 'selected' : '' }} value="16 years">16 years</option>
                                  <option {{ ($pwdpinfo->qualification) == '14 years' ? 'selected' : '' }} value="14 years">14 years</option>
                                  <option {{ ($pwdpinfo->qualification) == '12 years' ? 'selected' : '' }} value="12 years">12 years</option>
                                  <option {{ ($pwdpinfo->qualification) == '10 years' ? 'selected' : '' }} value="10 years">10 years</option>
                                  <option {{ ($pwdpinfo->qualification) == '8 years' ? 'selected' : '' }} value="8 years">8 years</option>
                                  <option {{ ($pwdpinfo->qualification) == '5 years' ? 'selected' : '' }} value="5 years">5 years</option>
                                  <option {{ ($pwdpinfo->qualification) == '4 years' ? 'selected' : '' }} value="4 years">4 years</option>
                                  <option {{ ($pwdpinfo->qualification) == '3 years' ? 'selected' : '' }} value="3 years">3 years</option>
                                  <option {{ ($pwdpinfo->qualification) == '2 years' ? 'selected' : '' }} value="2 years">2 years</option>
                                  <option {{ ($pwdpinfo->qualification) == '1 years' ? 'selected' : '' }} value="1 years">1 years</option>
                                  <option {{ ($pwdpinfo->qualification) == 'Prep' ? 'selected' : '' }} value="Prep">Prep</option>
                                  <option {{ ($pwdpinfo->qualification) == 'Nursery' ? 'selected' : '' }} value="Nursery">Nursery</option>
                                  <option {{ ($pwdpinfo->qualification) == 'None' ? 'selected' : '' }} value="None">None</option>
                                </select>
                              </div>
                            </div>
                            <div class="form-row">
                              <div class="form-holder form-holder-2">
                                <label for="maritalstatus" class="special-label">Marital Status:</label>
                                <select name="maritalstatus" id="maritalstatus" class="form-control" autocomplete="off" value="{{old('maritalstatus') ?? $pwdpinfo->maritalstatus}}" required>
                                  <option disabled selected>Please Select any option</option>
                                  <option {{ ($pwdpinfo->maritalstatus) == 'Married' ? 'selected' : '' }} value="Married">Married</option>
                                  <option {{ ($pwdpinfo->maritalstatus) == 'Widow' ? 'selected' : '' }} value="Widow">Widow</option>
                                  <option {{ ($pwdpinfo->maritalstatus) == 'Divorced' ? 'selected' : '' }} value="Divorced">Divorced</option>
                                  <option {{ ($pwdpinfo->maritalstatus) == 'Single' ? 'selected' : '' }} value="Single">Single</option>
                                </select>
                              </div>
                            </div>
                            <div class="form-row">
                              <div class="form-holder form-holder-2">
                                <label for="depfamily" class="special-label">No. of dependent family:</label>
                                <select name="depfamily" id="depfamily" class="form-control" autocomplete="off" value="{{old('depfamily') ?? $pwdpinfo->depfamily}}">
                                  <option value="" disabled selected>Please Select any option</option>
                                  <option {{ ($pwdpinfo->depfamily) == '0' ? 'selected' : '' }} value="0">0</option>
                                  <option {{ ($pwdpinfo->depfamily) == '1' ? 'selected' : '' }} value="1">1</option>
                                  <option {{ ($pwdpinfo->depfamily) == '2' ? 'selected' : '' }} value="2">2</option>
                                  <option {{ ($pwdpinfo->depfamily) == '3' ? 'selected' : '' }} value="3">3</option>
                                  <option {{ ($pwdpinfo->depfamily) == '4' ? 'selected' : '' }} value="4">4</option>
                                  <option {{ ($pwdpinfo->depfamily) == '5' ? 'selected' : '' }} value="5">5</option>
                                  <option {{ ($pwdpinfo->depfamily) == '6' ? 'selected' : '' }} value="6">6</option>
                                  <option {{ ($pwdpinfo->depfamily) == '7' ? 'selected' : '' }} value="7">7</option>
                                  <option {{ ($pwdpinfo->depfamily) == '8' ? 'selected' : '' }} value="8">8</option>
                                  <option {{ ($pwdpinfo->depfamily) == '9' ? 'selected' : '' }} value="9">9</option>
                                  <option {{ ($pwdpinfo->depfamily) == '10' ? 'selected' : '' }} value="10">10</option>

                                </select>
                              </div>
                            </div>
                            <div class="form-row">
                              <div class="form-holder form-holder-2">
                                <label for="religion" class="special-label">Religion:</label>
                                <select name="religion" id="religion" class="form-control" autocomplete="off" required>
                                  <option disabled selected>Please Select any option</option>
                                  <option {{ ($pwdpinfo->religion) == 'Muslim' ? 'selected' : '' }} value="Muslim">Muslim</option>
                                  <option {{ ($pwdpinfo->religion) == 'Non-Muslim' ? 'selected' : '' }} value="Non-Muslim">Non-Muslim</option>
                                  <option {{ ($pwdpinfo->religion) == 'Christian' ? 'selected' : '' }} value="Christian">Christian</option>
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
                          <label for="typeofd" class="required">Type of Disability:</label>
                          <select class="form-control" id="typeofd" name="typeofd" required value="{{old('typeofd') ? old('typeofd') :  $pwdpinfo->typeofd}}">
                            <option value="">Select Type of Disability</option>
                            @foreach (App\Models\Mso_type::all() as $key => $value)
                            <option {{ ($pwdpinfo->typeofd) == $value->id ? 'selected' : '' }} value="{{ $value->id }}">
                              {{ $value->name }}
                            </option>
                            @endforeach
                          </select>

                        </div>
                      </div>

                      <div class="form-row">
                        <div class="form-holder form-holder-2">
                          <label for="causeofd" class="required">Cause of Disability:</label>
                          <select class="form-control" id="causeofd" name="causeofd" required value="{{old('causeofd') ? old('causeofd') :  $pwdpinfo->causeofd}}">
                            <option value="">Select Cause of Disability</option>
                            @foreach (App\Models\Causeofd::all() as $key => $value)
                            <option {{ ($pwdpinfo->causeofd) == $value->id ? 'selected' : '' }} value="{{ $value->id }}">
                              {{ $value->name }}
                            </option>
                            @endforeach
                          </select>

                        </div>
                      </div>




                      <div class="form-row">
                        <div class="form-holder form-holder-2">
                          <label for="paddress">Permanent Address:</label>
                          <input type="text" placeholder="house no, street, city" class="form-control" id="paddress" name="paddress" autocomplete="off" value="{{old('paddress') ?? $pwdpinfo->paddress}}">
                          <span><i class="zmdi zmdi-pin"></i></span>
                        </div>
                      </div>
                      <div class="form-row">
                        <div class="form-holder form-holder-2">
                          <label for="ppaddress">Permanent Address:</label>
                          <input type="text" placeholder="house no, street, city" class="form-control" id="ppaddress" name="ppaddress" autocomplete="off" value="{{old('ppaddress') ?? $pwdpinfo->ppaddress}}">
                          <span><i class="zmdi zmdi-pin"></i></span>
                        </div>
                      </div>
                      <div class="form-row">
                        <div class="form-holder form-holder-2">
                          <label for="nationality">Nationality:</label>
                          <select for="nationality" name="nationality" id="nationality" class="form-control" autocomplete="off" value="{{old('nationality') ?? $pwdpinfo->nationality}}" required>
                            <option disabled selected>Select any option</option>
                            <option {{ ($pwdpinfo->nationality) == 'Pakistani' ? 'selected' : '' }} value="Pakistani">Pakistani</option>
                            <option {{ ($pwdpinfo->nationality) == 'Double Pakistani and Other' ? 'selected' : '' }} value="Double Pakistani and Other">Dual (Pakistani and Other)</option>

                          </select>
                        </div>
                      </div>
                      <div class="form-row">
                        <div class="form-holder form-holder-2">
                          <label for="district" class="required">District of Domicile:</label>
                          <select class="form-control" id="district" name="district" required value="{{old('district') ? old('district') :  $pwdpinfo->district}}">
                            <option value="">Select District</option>
                            @foreach (App\Models\Districtofd::all() as $key => $value)
                            <option {{ ($pwdpinfo->district) == $value->id ? 'selected' : '' }} value="{{ $value->id }}">
                              {{ $value->name }}
                            </option>
                            @endforeach
                          </select>

                        </div>
                      </div>

                      <div class="form-row">
                        <div class="form-holder form-holder-3">
                          <label for="phone">Phone Number:</label>
                          <input type="text" placeholder="+92xxxxxxxxxx" class="form-control" id="phone" name="phone" autocomplete="off" value="{{old('phone') ?? $pwdpinfo->phone}}">
                        </div>
                        <div class="form-holder">
                          <label for="regdate">Registration Date:</label>
                          <input type="date" placeholder="select date" class="form-control" id="regdate" name="regdate" autocomplete="off" value="{{old('regdate') ?? $pwdpinfo->regdate}}">
                        </div>

                      </div>

                      </section>



                      <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha256-4+XzXVhsDmqanXGHaHvgh1gMQKX40OUvDEBTu8JcmNs=" crossorigin="anonymous"></script>
                      <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.6.0/dist/umd/popper.min.js" integrity="sha384-KsvD1yqQ1/1+IA7gi3P0tyJcT3vR+NdBTt13hSJ2lnve8agRGXTTyNaBYmCR/Nwi" crossorigin="anonymous"></script>
                      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.min.js" integrity="sha384-nsg8ua9HAw1y0W1btsyWgBklPnCUAFLuTMS2G72MMONqmOymq585AcH49TLBQObG" crossorigin="anonymous"></script>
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

                        function validateFile(event, inputFieldId) {
                          const InputFile = document.getElementById(inputFieldId);
                          const file = InputFile.files[0];

                          if (file) {
                            const fileType = file.type;
                            const validTypes = ['image/png', 'image/jpeg', 'image/jpg'];
                            if (!validTypes.includes(fileType)) {
                              alert('Invalid file type. Only JPEG, JPG, and PNG are allowed.');
                              event.preventDefault();
                              InputFile.value = '';
                              return false;
                            }
                          }

                          return false;

                        }
                      </script>
                      <!-- SECTION 2 -->
                      <h2>
                        <span class="step-icon"><i class="zmdi zmdi-check"></i></span>
                        <span class="step-text">Education</span>
                      </h2>
                      <section>
                        <div class="inner">

                          <div class="form-row0">

                            <div class="panel panel-header">
                              <div class="panel panel-footer">



                                <h6 style="text-align:center; color: white;"><span class="badge badge-light">Education Detail</span></h6>



                                <div class="col-md-15" style="margin-left: -15px">

                                  <div class="table-responsive">

                                    <table id="test-table" class="table table-condensed">

                                      <thead>

                                        <tr>

                                          <th>Name of Institute</th>
                                          <th>Degree Name</th>
                                          <th>Subject</th>
                                          <th>Grade</th>
                                          <th>Year</th>

                                        </tr>

                                      </thead>

                                      <tbody id="test-body">




                                        {{-- try this --}}

                                        @foreach ($pwdpinfo->pwdpedus as $pwdedu)

                                        <tr id="row0">

                                          <input type="hidden" name='main_id[]' value="{{$pwdedu->id}}">

                                          <td style="color:black">

                                            {{-- <input name='uniname[]' value="{{$pwdedu->uniname}}" type='text' class='form-control' aria-describedby="choicesHelp" id="uniname" aria-describedby="choicesHelp" autocomplete="off" /> --}}
                                            <select for="uniname[]" name="uniname[]" id="uniname[]" class="form-control" aria-describedby="choicesHelp" autocomplete="off">
                                              @foreach($uninames as $fc)

                                              @if(old('pwdedu->uniname', $pwdedu->uniname) == $fc->id )
                                              <option value="{{ $fc->id }}" selected>{{ $fc->name }}</option>
                                              @else
                                              <option value="{{ $fc->id }}">{{ $fc->name}}</option>
                                              @endif

                                              @endforeach
                                          </td>


                                          <td style="color:black">

                                            {{-- <input name='degreename[]' value="{{ $pwdedu->degreename}}" type='text' class='form-control' aria-describedby="choicesHelp" id="degreename" aria-describedby="choicesHelp" autocomplete="off" /> --}}
                                            <select for="degreename[]" name="degreename[]" id="degreename[]" class="form-control" aria-describedby="choicesHelp" autocomplete="off">
                                              @foreach($degreenames as $fc)

                                              @if(old('pwdedu->degreename', $pwdedu->degreename) == $fc->id )
                                              <option value="{{ $fc->id }}" selected>{{ $fc->name }}</option>
                                              @else
                                              <option value="{{ $fc->id }}">{{ $fc->name}}</option>
                                              @endif

                                              @endforeach

                                          </td>

                                          <td style="color:black">
                                            {{-- <input name='majorsub[]' value="{{ $pwdedu->majorsub}}" type='text' class='form-control' aria-describedby="choicesHelp" id="majorsub" aria-describedby="choicesHelp" autocomplete="off" /> --}}
                                            <select for="majorsub[]" name="majorsub[]" id="majorsub[]" class="form-control" aria-describedby="choicesHelp" autocomplete="off">
                                              @foreach($majorsubs as $fc)

                                              @if(old('pwdedu->majorsub', $pwdedu->majorsub) == $fc->id )
                                              <option value="{{ $fc->id }}" selected>{{ $fc->name }}</option>
                                              @else
                                              <option value="{{ $fc->id }}">{{ $fc->name}}</option>
                                              @endif

                                              @endforeach
                                          </td>


                                          <td style="color:black">
                                            <select for="grade[]" name="grade[]" id="grade[]" class='form-control input-md' aria-describedby="choicesHelp" autocomplete="off">
                                              @foreach($grades as $fc)

                                              @if(old('pwdedu->grade', $pwdedu->grade) == $fc->id )
                                              <option value="{{ $fc->id }}" selected>{{ $fc->name }}</option>
                                              @else
                                              <option value="{{ $fc->id }}">{{ $fc->name}}</option>
                                              @endif

                                              @endforeach
                                              <!-- <input name='grade[]' value="{{$pwdedu->grade}}" type='text' class='form-control' aria-describedby="choicesHelp" id="grade" aria-describedby="choicesHelp" autocomplete="off"  /> -->

                                          </td>


                                          <td style="color:black">

                                            <input name='passingyear[]' value="{{$pwdedu->passingyear}}" type='text' class='form-control' aria-describedby="choicesHelp" id="passingyear" aria-describedby="choicesHelp" autocomplete="off" />

                                          </td>


                                          <td style="color:black">

                                            <input class='delete-row0 btn btn-primary' style="width: 100%" type='button' value='Delete' />

                                          </td>

                                        </tr>
                                        @endforeach
                                      </tbody>

                                    </table>

                                    {{-- <input id='add-row0' class='btn btn-primary' type='button' value='Add More Education' /> --}}

                                  </div>

                                </div>
                              </div>

                            </div>



                          </div>




                      </section>

                      <!-- SECTION 3 -->
                      <h2>
                        <span class="step-icon"><i class="zmdi zmdi-check"></i></span>
                        <span class="step-text">Experience</span>
                      </h2>
                      <section>
                        <div class="inner">


                          <div class="form-row1">

                            <div class="panel panel-header">
                              <div class="panel panel-footer">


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
                                          <input type="hidden" name='mainj_id[]' value="{{$pwdjob->id}}">
                                          <td>

                                            <input style="color: black" name='companyname[]' value="{{old('companyname') ?? $pwdjob->companyname}}" type='text' class='form-control' />

                                          </td>

                                          <td>

                                            <input style="color: black" name='jobtype[]' value="{{old('jobtype') ?? $pwdjob->jobtype}}" type='text' class='form-control input-md' />

                                          </td>

                                          <td>

                                            <input style="color: black" name='designation[]' value="{{old('designation') ?? $pwdjob->designation}}" type='text' class='form-control input-md' />

                                          </td>

                                          <td>

                                            <input style="color: black" name='jobfrom[]' value="{{old('jobfrom') ?? $pwdjob->jobfrom}}" type='text' class='form-control input-md' />

                                          </td>

                                          <td>

                                            <input style="color: black" name='jobto[]' value="{{old('jobto') ?? $pwdjob->jobto}}" type='text' class='form-control input-md' />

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
                      </section>

                      <h2>
                        <span class="step-icon"><i class="zmdi zmdi-check"></i></span>
                        <span class="step-text" id="file">Files</span>
                      </h2>
                      <section>
                        @forelse ($pwdpinfo->pwdpfiles as $pwdfile)
                        <div class="form-row">

                          <div class="form-holder">
                            <label style="color: white;">Choose CNIC front side</label>
                          </div>
                        </div>
                        <div class="form-row">
                          <div class="form-holder">
                            <input style="color: white;" type="file" name="imagecnicf" id="imagecnicf" class="form-control" onchange="previewFile(this);validateFile(event , 'imagecnicf')"" accept=".png,.jpg,.jpeg" />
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
                            <input style="color: white;" type="file" name="imagecnicb" id="imagecnicb" class="form-control" onchange="previewFile(this);validateFile(event , 'imagecnicb')"" accept=".png,.jpg,.jpeg" />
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

                              <input style="color: white;" type="file" id="degreefile" name="degreefile" accept=".png,.jpg,.jpeg" onchange="validateFile(event , 'degreefile')">
                              <p><img src="{{asset('/uploadfiles/education/'.$pwdfile->degreefile)}}" alt="{{$pwdfile->degreefile}}" style="max-width:100px;" /></p>
                              <h4 style="color: #fff;">Please Upload B-Form</h4>

                              <input style="color: white;" type="file" id="certifile" name="certifile" accept=".png,.jpg,.jpeg" onchange="validateFile(event , 'certifile')">
                              <p><img src="{{asset('/uploadfiles/bform/'.$pwdfile->certifile)}}" alt="{{$pwdfile->certifile}}" style="max-width:100px;" /></p>
                              <h4 style="color: #fff;">Please Upload All Experience letter / Certificates</h4>

                              <input style="color: white;" type="file" id="expfile" name="expfile" accept=".png,.jpg,.jpeg" onchange="validateFile(event , 'expfile')">
                              <p><img src="{{asset('/uploadfiles/experience/'.$pwdfile->expfile)}}" alt="{{$pwdfile->expfile}}" style="max-width:100px;" /></p>
                            </div>
                          </div>
                  </div>
                </div>
                @empty
    <div class="form-row">

                          <div class="form-holder">
                            <label style="color: white;">Choose CNIC front side</label>
                          </div>
                        </div>
                        <div class="form-row">
                          <div class="form-holder">
                            <input style="color: white;" type="file" name="imagecnicf" id="imagecnicf" class="form-control" onchange="previewFile(this);validateFile(event , 'imagecnicf')"" accept=".png,.jpg,.jpeg" />
                          </div>
                        </div>
                        <div class="form-row">
                          <div class="form-holder">
                   
                          </div>
                        </div>
                        <div class="form-row">

                          <div class="form-holder">
                            <label style="color: white;">Choose CNIC back side</label>
                          </div>
                        </div>
                        <div class="form-row">
                          <div class="form-holder">
                            <input style="color: white;" type="file" name="imagecnicb" id="imagecnicb" class="form-control" onchange="previewFile(this);validateFile(event , 'imagecnicb')"" accept=".png,.jpg,.jpeg" />
                          </div>
                        </div>
                        <div class="form-row">
                          <div class="form-holder">
                   
                          </div>
                        </div>

                        <body style="background: #fff;">
                          <div class="container">
                            <div class="row">

                              <h4 style="color: #fff;">Please Upload All Degrees/ Diploma/ Educational Certificates</h4>

                              <input style="color: white;" type="file" id="degreefile" name="degreefile" accept=".png,.jpg,.jpeg" onchange="validateFile(event , 'degreefile')">
                        
                              <h4 style="color: #fff;">Please Upload B-Form</h4>

                              <input style="color: white;" type="file" id="certifile" name="certifile" accept=".png,.jpg,.jpeg" onchange="validateFile(event , 'certifile')">
                        
                              <h4 style="color: #fff;">Please Upload All Experience letter / Certificates</h4>

                              <input style="color: white;" type="file" id="expfile" name="expfile" accept=".png,.jpg,.jpeg" onchange="validateFile(event , 'expfile')">
                      
                            </div>
                          </div>
                  </div>
                </div>
                @endforelse
                </section>
              </div>

              <!-- Submit Buton -->
              <button type="submit" style="border-radius: 10px;" class="updatebtn btn btn-primary vertical-center mx-auto">Update Data</button>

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

      var row0 = 1;

      $(document).on("click", "#add-row0", function() {

        var new_row0 = '<tr id="row0' + row0 + '"><td><input style="color:black" name="uniname[]' + row0 +
          '" type="text" class="form-control" /></td><td><input style="color:black" name="degreename[]' + row0 +
          '" type="text" class="form-control" /></td><td><input style="color:black" name="majorsub[]' + row0 +
          '" type="text" class="form-control" /></td><td><input style="color:black" style="color:black" name="grade[]' + row0 +
          '" type="text" class="form-control" /></td><td><input style="color:black" name="passingyear[]' + row0 +
          '" type="text" class="form-control" /></td><td><input  style="color:black" class="delete-row0 btn btn-primary" type="button" value="Delete" /></td></tr>';



        $('#test-body').append(new_row0);

        row0++;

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
          '" type="text" class="form-control" /></td><td><input style="color:black" name="designation[]' + row1 +
          '" type="text" class="form-control" /></td><td><input  style="color:black"  name="jobfrom[]' + row1 +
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
    @csrf

    @endsection
    </div>

    </div>
    </div>

</x-app-layout>