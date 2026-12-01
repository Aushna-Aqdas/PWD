<!DOCTYPE html>
<html lang="en">

<head>

    <script type="text/javascript">
        $(document).ready(function() {
            $('#gc').selectpicker();
        });
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://use.fontawesome.com/releases/v5.15.1/js/all.js" crossorigin="anonymous"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js"></script>
    <script src="\https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/js/bootstrap-select.min.js"></script>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.1.1/css/bootstrap.min.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.1/css/bootstrap-select.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.1.3/css/bootstrap.min.css" />
    <link rel="stylesheet" href="{{ asset('css/Bootstrap1.css') }}">
    <style>
        {{-- form validation --}} <style>label {
            display: block;
            margin: 1px;
            padding: 1px;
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

        select:invalid {
            background-color: #ffdddd;
        }

        select:valid {
            background-color: white;
        }

        input:required {
            border-color: #800000;
            border-width: 3px;
        }

        input:required:invalid {
            border-color: #c00000;
        }
    </style>
    <style>
        {{-- Code for asterisk --}} <style>.required:after {
            content: " *";
            color: red;
        }

        {{-- for ading education table --}} {{-- form validation --}} < !-- Main Style Css --><title>Certificate</title>.form-check-inline .form-check-input {
            position: absolute;
            margin-top: .5rem;
            margin-right: 2.0rem;
            margin-left: -2rem;
        }

        #regForm {
            background-color: #5b3388;
            color: #fff;
            margin: 10px auto;
            font-size: 15px;
            font-family: Raleway;
            padding: 15px;
            width: 95%;
            height: 10%;
            min-width: 300px;
            border: 3px solid #5ca58f !important;
        }
    </style>
</head>

<body>

    @forelse($pwdpinfos as $pwdpinfo)
        @if ($user == $pwdpinfo->puser_id)
            <h2 style="text-align:center;"class="section-title"><U>DRTC(District rehabilitation & Training
                    Committee)</U></h2>



            <div class="border-pattern">
                <div class="content">

                    <div class="inner-content">



                        <table class="table ">
                            <thead>
                                <tr>

                                    <td colspan=""><img src="{{ asset('/uploads/profileimg/' . $pwdpinfo->image) }}"
                                            alt="Image {{ $pwdpinfo->image }}" style="max-width:100px;" /></td>


                                    <td style="padding-left:100px; text-align:center;"colspan=""><b>GOVERNMENT OF THE
                                            PUNJAB</b> <br>
                                        <b>SOCIAL WELFARE, AND BAIT-UL-MAAL DEPARTMENT </b><br>
                                        <b>(PROVINCIAL COUNCIL FOR THE REHABILITATION OF DISABLE PERSONS)</b>
                                    </td>

                                    <td colspan="" style="text-align: right;"><b>Reg. No.
                                            PCRDP:</b>&nbsp&nbsp{{ $pwdpinfo->regnum }}<br>
                                        <b> Dated: </b>&nbsp&nbsp{{ $pwdpinfo->adate }}
                                    </td>
                                </tr>
                                <tr>

                                </tr>
                            </thead>
                            <tbody>

                                <tr>
                                    <td></td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="wizard-v5-content">

                            <div class="wizard-form">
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
                                <form id="regForm" method="POST" action="{!! route('visession') !!}"
                                    enctype="multipart/form-data">
                                    @csrf
                                    <div>
                                        <h3 style="text-align:center;"for=""><span class="badge badge-dark"><span
                                                    style="color:red"></span>Application Form</span></h3>

                                        <!-- file -->



                                        <br>
                                        <h6 style="text-align:left;color:#fff;"for=""><span><span
                                                    style="color:red"></span><U><B>Basic Information</B></U></span></h6>
                                        <div
                                            style="border: 1px solid black;margin-left:10px;margin-right:10px;color:#000;background-color:cadetblue">
                                            <div class="form-row">
                                                <div class="col">
                                                    <label><B>Name</B></label>
                                                    <input disabled type="text" class="form-control"
                                                        value="{{ $pwdpinfo->firstname }}{{ $pwdpinfo->lastname }}">
                                                </div>
                                                <div class="col">
                                                    <label><B>{{ $pwdpinfo->relationship }}</B></label>
                                                    <input disabled type="text" class="form-control"
                                                        value="{{ $pwdpinfo->father_spouse_name }}">
                                                </div>
                                                <div class="col">
                                                    <label><B>Marital Status</B></label>
                                                    <input disabled type="text" class="form-control"
                                                        value="{{ $pwdpinfo->maritalstatus }}">
                                                </div>
                                                <div class="col">
                                                    <label><B>NIC/CNIC/NICOP NO</B></label>
                                                    <input disabled type="text" class="form-control"
                                                        value="{{ $pwdpinfo->cnic }}">
                                                </div>
                                                <div class="col">
                                                    <label><B>Date of Birth</B></label>
                                                    <input disabled type="text" class="form-control"
                                                        value="{{ $pwdpinfo->dob }}">
                                                </div>
                                                <div class="col">
                                                    <label><B>Cause of Disability</B></label>
                                                    @foreach ($causes as $cause)
                                                        @if ($pwdpinfo->docform_causeofd == $cause->id)
                                                            <input disabled type="text" class="form-control"
                                                                value="{{ $cause->name }}">
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>

                                            <div class="form-row">



                                                <div class="col">
                                                    <label><B>Type of Disability</B></label>
                                                    @foreach ($types as $types)
                                                        @if ($pwdpinfo->docform_typeofd == $types->id)
                                                            <input disabled type="text" class="form-control"
                                                                value="{{ $types->name }}">
                                                            <input type="hidden" name="name" id="name"
                                                                class="form-control" value="{{ $types->name }}">
                                                        @endif
                                                    @endforeach
                                                </div>
                                                <div class="col">
                                                    <label><B>Qualification</B></label>
                                                    <input disabled type="text" class="form-control"
                                                        value="{{ $pwdpinfo->qualification }}">

                                                </div>
                                                <div class="col">
                                                    <label><B>Nature of Disability</B></label>
                                                    @foreach ($natures as $nature)
                                                        @if ($pwdpinfo->docform_natureofd == $nature->id)
                                                            <input disabled type="text" class="form-control"
                                                                value="{{ $nature->name }}">
                                                        @endif
                                                    @endforeach
                                                </div>
                                                <div class="col">
                                                    <label><B>Permanent Address</B></label>
                                                    <input disabled type="text" class="form-control"
                                                        value="{{ $pwdpinfo->paddress }}">
                                                </div>

                                                <div class="col">
                                                    <label><B>Present Address</B></label>
                                                    <input disabled type="text" class="form-control"
                                                        value="{{ $pwdpinfo->ppaddress }}">

                                                </div>
                                                <div class="col-3">
                                                    <label><B>Finding of Board (Fit to Work)</B></label>
                                                    <input disabled type="text" class="form-control"
                                                        value="{{ $pwdpinfo->fittowork }}">

                                                </div>
                                            </div>
                                            <div class="form-row">
                                                <div class="col">
                                                    <label><B>if Fit<br> Specify Job:</B></label>
                                                    <input disabled type="text" class="form-control"
                                                        value="{{ $pwdpinfo->fitjob }}">

                                                </div>
                                                <div class="col">
                                                    <label><B>Prosthesis <br>(If any Required):</B></label>
                                                    <input disabled type="text" class="form-control"
                                                        value="{{ $pwdpinfo->prosthesis }}">

                                                </div>
                                                <div class="col">
                                                    <label><B>Training (If Any Required), Nature and
                                                            Duration:</B></label>
                                                    <input disabled type="text" class="form-control"
                                                        value="{{ $pwdpinfo->dtraining }}">

                                                </div>
                                                <div class="col">
                                                    <label><B>Protective Equipment (If Any) Recommended ):</B></label>
                                                    <input disabled type="text" class="form-control"
                                                        value="{{ $pwdpinfo->equipment }}">

                                                </div>
                                                <div class="col">
                                                    <label><B>Medical Treatment (If Any) Recommended:</B></label>
                                                    <input disabled type="text" class="form-control"
                                                        value="{{ $pwdpinfo->mtreatment }}">
                                                    <input type="hidden" name="district" class="form-control"
                                                        value="{{ $pwdpinfo->district }}">
                                                </div>

                                            </div>

                                        </div>
                                        <h6 style="text-align:left;color:#fff;"for=""><span><span
                                                    style="color:red"></span><U><B>Monthly
                                                        Income(Information)</B></U></span></h6>
                                        <div style="border: 1px solid black;margin-left:10px;margin-right:10px;">
                                            <!-- Tehsil -->
                                            <div class=" form-row">
                                                <div class="col-3">

                                                    <label><U><B>Select Tehsil Name</B></U>
                                                        @error('dfile')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                </div>
                                                <div class="col-5">
                                                    <select name="tehsil_id" id="tehsil_id"
                                                        oninput="this.className = ''" type="text"
                                                        class="dropdown  @error('age_group') is-invalid @enderror"
                                                        placeholder="Select Tehsil"value="{{ old('tehsil') }}"
                                                        autocomplete="tehsil" autofocus>
                                                        <option value="0">Select Tehsil Name</option>
                                                        @foreach ($tehsils as $tehsils)
                                                            @if ($pwdpinfo->district == $tehsils->district_id)
                                                                <option value="{{ $tehsils->id }}">
                                                                    {{ $tehsils->tname }}
                                                            @endif
                                                        @endforeach

                                                    </select>
                                                    @error('faname')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="col-4">


                                                </div>
                                            </div>
                                            <!-- Monthly income -->
                                            <div class="row form-row">
                                                <div class="col-sm-12 col-md-2">

                                                    <label><U><B>Monthly Income(If Earns In Rs.):</B></U>
                                                        @error('dfile')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                </div>
                                                <div class="meetingdatetext col-sm-12 col-md-2">
                                                    <input name="dincome" id="dincome"
                                                        oninput="this.className = ''" type="integer"
                                                        class="form-control  @error('age_group') is-invalid @enderror"
                                                        placeholder="Monthly Income(if Any)"value="{{ old('dincome') }}"
                                                        autocomplete="dincome" autofocus>
                                                    @error('faname')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <input type="hidden" placeholder=""
                                                    value="{{ $pwdpinfo->pwdpinfos_id }}" class="form-control"
                                                    id="pwdpinfos_id" name="pwdpinfos_id">

                                                <!-- Residence -->
                                                <div class="col-sm-12 col-md-1">
                                                    <label><U><B>Residence:</B></U>

                                                </div>
                                                <div class="meetingdatetext col-sm-12 col-md-6">



                                                    <div class="form-check form-check-inline">


                                                        <input class="form-check-input" name="residence"type="radio"
                                                            id="residence" value="Personal"autocomplete="Personal"
                                                            autofocus>
                                                        <label class="form-check-label"
                                                            for="Personal">{{ __('Personal') }}</label>
                                                    </div>


                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input" name="residence"type="radio"
                                                            id="residence" value="Rented" autocomplete="Rented"
                                                            autofocus>
                                                        <label
                                                            class="form-check-label"for="Rented">{{ __('Rented') }}</label>

                                                    </div>
                                                    @error('aid')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <!-- Application Date -->
                                            <div class="row form-row">
                                                <div class="col-sm-12 col-md-2">

                                                    <label><U><B>Application Date:</B></U>
                                                        @error('dfile')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                </div>
                                                <div class="meetingdatetext col-sm-12 col-md-2">
                                                    <input name="appdate" id="appdate"
                                                        oninput="this.className = ''" type="date"
                                                        class="form-control  @error('age_group') is-invalid @enderror"
                                                        placeholder="Application Date"value="{{ old('appdate') }}"
                                                        autocomplete="appdate" autofocus>
                                                    @error('faname')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                            </div>
                                            <!-- Family Details -->
                                            <h6 style="text-align:center;color:#fff;"for=""><span><span
                                                        style="color:red"></span><U><B>Family Detail</B></U></span>
                                            </h6>

                                            <div class="col-md-15" style="margin-left: 15px">
                                                <div class="table-responsive">
                                                    <table id="test-table" class="table table-condensed">
                                                        <thead>
                                                            <tr>
                                                                <th style="color:#fff;">Name</th>
                                                                <th style="color:#fff;">Age</th>
                                                                <th style="color:#fff;">Disable/Not Disable</th>
                                                                <th style="color:#fff;">Monthly Income(If Earns)</th>
                                                                <th style="color:#fff;">Relationship_with_Applicant
                                                                </th>
                                                            </tr>
                                                        </thead>
                                                        <tbody id="test-body">
                                                            <tr id="row0">
                                                                <td>
                                                                    <input name='name1[]'id='name1[]' value=''
                                                                        type='text' class='form-control' />
                                                                </td>
                                                                <td>
                                                                    <input name='age1[]' id='age1[]'
                                                                        value='' type='number'min="0" max="70"
                                                                        class='form-control input-md' />
                                                                </td>
                                                                <td>
                                                                    <input name='disable1[]' id='disable1[]'
                                                                        value='' type='text'
                                                                        class='form-control input-md' />
                                                                </td>
                                                                <td>
                                                                    <input name='monthly1[]' id='monthly1[]'
                                                                        value='' type='integer'
                                                                        class='form-control input-md' />
                                                                </td>
                                                                <td>
                                                                    <input name='relation1[]' id='relation1[]'
                                                                        value='' type='text'
                                                                        class='form-control input-md' />
                                                                </td>


                                                                <td>
                                                                    <input
                                                                        style="color:#fff;"class='delete-row btn btn-primary'
                                                                        type='button' value='Delete' />
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <input style="color:#fff;"id='add-row' class='btn btn-primary'
                                                        type='button' value='Add More Siblings' />
                                                </div>
                                            </div>
                                        </div>


                                        <h6 style="text-align:left;color:#fff;"for=""><span><span
                                                    style="color:red"></span><U><B>Account
                                                        Holder(Information)</B></U></span></h6>
                                        <div style="border: 1px solid black;margin-left:10px;margin-right:10px;">
                                            <div class="row form-row">
                                                <div class="col-sm-12 col-md-3">
                                                    <h4 style="text-align:left;"for=""><span
                                                            class="badge badge-dark"><span
                                                                style="color:red">*</span>Account No:</span></h4>
                                                    @error('dfile')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="meetingdatetext col-sm-12 col-md-3">
                                                    <input name="accountn" id="accountn"
                                                        oninput="this.className = ''" type="text"
                                                        class="form-control  @error('age_group') is-invalid @enderror"
                                                        placeholder="Account No"value="{{ old('accountn') }}"
                                                        autocomplete="accountn" autofocus>
                                                    @error('accountn')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                @if ($pwdpinfo->docform_typeofd == '4')
                                                    <div class="col-sm-12 col-md-3">
                                                        <h4 style="text-align:left;"for=""><span
                                                                class="badge badge-dark"><span
                                                                    style="color:red">*</span>Account Holder
                                                                Name:</span></h4>
                                                        @error('dfile')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                                    <div class="meetingdatetext col-sm-12 col-md-3">
                                                        <input name="accounthn" id="accounthn"
                                                            oninput="this.className = ''" type="text"
                                                            class="form-control  @error('age_group') is-invalid @enderror"
                                                            placeholder="Account Holder Name"value="{{ old('accounthn') }}"
                                                            autocomplete="accountn" autofocus>
                                                        @error('accountn')
                                                            <span class="invalid-feedback" role="alert">
                                                                <strong>{{ $message }}</strong>
                                                            </span>
                                                        @enderror
                                                    </div>
                                            </div>

                                            <div class="row form-row">
                                                <div class="col-sm-12 col-md-5">
                                                    <h4 style="text-align:left;"for=""><span
                                                            class="badge badge-dark"><span
                                                                style="color:red">*</span>Relationship With Account
                                                            Holder:</span></h4>
                                                    @error('dfile')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>
                                                <div class="meetingdatetext col-sm-12 col-md-3">
                                                    <select class="dropdown" id="accountr" name="accountr"
                                                        value=""autocomplete="accountr">
                                                        <option class="dropdown-item" value="NULL">Select
                                                            relationship</option>
                                                        <option class="dropdown-item" value="Self">Self</option>
                                                        <option class="dropdown-item" value="Mother">Mother</option>
                                                        <option class="dropdown-item" value="Father">Father</option>
                                                        <option class="dropdown-item" value="Brother ">Brother
                                                        </option>
                                                        <option class="dropdown-item" value="Sister">Sister</option>
                                                        <option class="dropdown-item" value="Son ">Son</option>
                                                        <option class="dropdown-item" value="Daughter">Daughter
                                                        </option>
                                                        <option class="dropdown-item" value="Husband">Husband</option>
                                                        <option class="dropdown-item" value="Wife">Wife</option>
                                                        <option class="dropdown-item" value="Grandparents">
                                                            Grandparents</option>
                                                    </select>
                                                </div>
                                            </div>
        @endif

        </div>
        <!-- Preference Details -->

        <h6 style="text-align:center;color:#fff;"for=""><span><span style="color:red"></span><U><B>Note:</B>Preference
                    will be given to those applicant who are not geting any Other facility from government:</U></span>
        </h6>

        <!-- Residence -->
        <div class="form-row">
            <div class="col-sm-12 col-md-4">
                <label><U><B>Avail Any Government Service?</B></U>

            </div>
            <div class="meetingdatetext col-sm-12 col-md-6">



                <div class="form-check form-check-inline">


                    <input class="form-check-input" onchange="yesnoCheck6(this);" name="gcp"type="radio"
                        id="gcp" value="Yes"autocomplete="Personal" autofocus>
                    <label class="form-check-label" for="Yes">{{ __('Yes') }}</label>
                </div>


                <div class="form-check form-check-inline">
                    <input class="form-check-input"onchange="yesnoCheck6(this);" name="gcp"type="radio"
                        id="gcp" value="No" autocomplete="Rented" autofocus>
                    <label class="form-check-label"for="No">{{ __('No') }}</label>

                </div>
                @error('aid')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>
        </div>
        <div id="ifYes3" style="display: none;border: 1px solid black;margin-left:10px;margin-right:10px;">
            <div class="form-row">
                <div class="col-4">
                    <h4 style="text-align:left;"for=""><span class="badge badge-dark"><span
                                style="color:red">*</span>Government Services :</span></h4>

                </div>
                <div class="col-4">


                    <select oninput="this.className = ''" class="selectpicker" multiple data-live-search="true"
                        id="gc" name="gc[]" value=""autocomplete="gc[]" autofocus>

                        <option class="dropdown-item" value="Health_Card">Health Card</option>
                        <option class="dropdown-item" value="Khidmat_Card">Khidmat Card</option>
                        <option class="dropdown-item" value="Government_Job ">Government Job </option>
                        <option class="dropdown-item" value="Ihsas_Program ">Ihsas Program</option>
                        <option class="dropdown-item" value="BISP ">BISP</option>
                        <option class="dropdown-item" value="Bait-ul-Maal">Bait-ul-Maal</option>
                    </select>
                </div>
            </div>
        </div>
        <div style="overflow:auto;">

            <td colspan="2">

            </td>
            </tr>

        </div>
        </div>
        <script>
            // Add row
            var row = 1;
            $(document).on("click", "#add-row", function() {
                var new_row = '<tr id="row' + row + '"><td><input name="name1[]' + row +
                    '" type="text" class="form-control" /></td><td><input name="age1[]' + row +
                    '" type="Number" class="form-control" /></td><td><input name="disable1[]' + row +
                    '" type="text" class="form-control" /></td><td><input name="monthly1[]' + row +
                    '" type="integer" class="form-control" /></td><td><input name="relation1[]' + row +
                    '" type="text" class="form-control" /></td><td><input class="delete-row btn btn-primary" type="button" value="Delete" /></td></tr>';

                $('#test-body').append(new_row);
                row++;
                return false;
            });
            $(document).on("click", ".delete-row", function() {
                if (row > 1) {
                    $(this).closest('tr').remove();
                    row--;
                }
                return false;
            });
        </script>
        <script>
            function yesnoCheck5(that) {

                if (that.value == "Assistive") {
                    document.getElementById("ifYes2").style.display = "block";
                } else {
                    document.getElementById("ifYes2").style.display = "none";
                }
            }
        </script>

        <!------------------->






        <button type="submit" style="background-color:royalblue;" class="btn">Next</button>







        </section>

        </div>
        </div>

        </form>

        </div>
        </div>
        </div>
        </div>
        </div>
    @else
        <p>
            <h>Login Error!</h>You are login as another user..please login from your user id.
        </p>
    @endif
@empty


    @endforelse


    <script>
        function yesnoCheck(that) {
            if (that.value == "Yes") {
                //alert("check");
                document.getElementById("ifYes").style.display = "block";
                document.getElementById("ifNo").style.display = "none";

            } else {

                document.getElementById("ifNo").style.display = "block";
                document.getElementById("ifYes").style.display = "none";

            }



            //alert("check");

        }
    </script>
    <script>
        function yesnoCheck6(that) {
            if (that.value == "Yes") {
                //alert("check");
                document.getElementById("ifYes3").style.display = "block";

                document.getElementById("ifYes4").style.display = "none";
            } else {


                document.getElementById("ifYes3").style.display = "none";
                document.getElementById("ifYes4").style.display = "block";
            }

            if (that.value == "No") {
                //alert("check");
                document.getElementById("ifYes3").style.display = "none";
                document.getElementById("ifYes4").style.display = "block";

            } else {


                document.getElementById("ifYes3").style.display = "block";
                document.getElementById("ifYes4").style.display = "none";
            }

            //alert("check");

        }
    </script>
    <script>
        $(document).ready(function() {
            $("#listProducts").change(function() {
                var url = $(this).children(":selected").text();
                switch (url) {

                    case "No":
                        $("#findProducts").attr('action', "{!! route('visession') !!}");
                        break;
                    case "Yes":
                        $("#findProducts").attr('action', "{!! route('visession1') !!}");
                        break;

                    default:
                        $("#findProducts").attr('action', "{!! route('visession') !!}");
                }
            });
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

    @csrf
    <script>
        $('select').selectpicker();
    </script>
    <!------ close------>
</body>

</html>
