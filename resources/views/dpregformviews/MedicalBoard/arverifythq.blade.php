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
                            <title>Assessment Report</title>
                            {{-- Code for asterisk --}}
                            <style>
                                .required:after {
                                    content: " *";
                                    color: red;
                                }
                            </style>
                            {{-- end --}}

                            {{-- code for verification radio text box --}}
                            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
                            <script>
                                $(document).ready(function() {
                                    $("input[type='radio']").change(function() {
                                        if ($(this).val() == "CNo") {
                                            $("#reasoncmdhq").show();

                                        } else {
                                            $("#reasoncmdhq").hide();

                                        }
                                    });
                                });
                            </script>

                            <script>
                                $(document).ready(function() {
                                    $("input[type='radio']").change(function() {
                                        if ($(this).val() == "VNo") {
                                            $("#reasonvocationalm").show();
                                        } else {
                                            $("#reasonvocationalm").hide();
                                        }
                                    });
                                });
                            </script>
                            <script>
                                $(document).ready(function() {
                                    $("input[type='radio']").change(function() {
                                        if ($(this).val() == "TNo") {
                                            $("#reasontechnicalm").show();
                                        } else {
                                            $("#reasontechnicalm").hide();
                                        }
                                    });
                                });
                            </script>
                            <script>
                                $(document).ready(function() {
                                    $("input[type='radio']").change(function() {
                                        if ($(this).val() == "SNo") {
                                            $("#reasonswofficer").show();
                                        } else {
                                            $("#reasonswofficer").hide();
                                        }
                                    });
                                });
                            </script>
                            {{-- end --}}




                            <meta charset="utf-8">
                            <meta name="csrf-token" content="content">
                            <meta name="viewport" content="width=device-width, initial-scale=1">
                            <meta name="csrf-token" content="{{ csrf_token() }}">

                            <link rel="stylesheet"
                                href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">


                            {{--  jquery datapicker specific code --}}
                            <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
                            <link href="http://code.jquery.com/ui/1.9.2/themes/smoothness/jquery-ui.css" rel="stylesheet" />
                            <script src="http://code.jquery.com/jquery-1.8.3.min.js"></script>
                            <script src="http://code.jquery.com/ui/1.9.2/jquery-ui.js"></script>

                            {{--  end jquery datapicker specific code --}}
                        </head>
                        <nav aria-label="breadcrumb" class="main-breadcrumb">
                            <ol class="breadcrumb">

                                <li> <a href="/index"><button class="btn btn-outline-primary">Back</button></a></li>
                                <li> <a href="{{ route('dashboard') }}"><button
                                            class="btn btn-outline-primary">Home</button></a></li>

                            </ol>
                        </nav>

                        <body>
                            <div class="container mt-5">
                                <div class="row justify-content-center">
                                    <div class="col-md-8">
                                        <div class="card">
                                            <div class="card-header"style="background-color:#2d3748;">
                                                <h2 class="text-success text-light">Assessment Report</h2>
                                            </div>
                                            <div class="card-body">
                                                @foreach ($assessmentreports as $assessmentreport)
                                                    <form class="form-register" id="form-register"
                                                        action="{{ route('thqassessmentreport.updatethq', $assessmentreport->id) }}"
                                                        method="post" enctype="multipart/form-data">
                                                        @csrf
                                                        @method ('patch')
                                                @endforeach
                                                <table class="table table-bordered">
                                                    <thead>
                                                        <tr>
                                                            @forelse($pwdpinfos as $pwdpinfo)
                                                                <th scope="col">Full Name: </th>
                                                                <td>{{ $pwdpinfo->firstname }} {{ $pwdpinfo->lastname }}
                                                                </td>
                                                                <th scope="col">{{ $pwdpinfo->relationship }}</th>
                                                                <td>{{ $pwdpinfo->father_spouse_name }}</td>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <tr>
                                                            <th>CNIC:</th>
                                                            <td>{{ $pwdpinfo->cnic }}</td>
                                                            <th>Date of Birth:</th>
                                                            <td>{{ $pwdpinfo->dob }}</td>
                                                        </tr>
                                                        <tr>

                                                            <th>Education Status:<br>
                                                                Qualification:</th>
                                                            <td>{{ $pwdpinfo->qualification }} <br>
                                                                @foreach ($degreenames as $degreename)
                                                                    @if ($pwdpinfo->degreename == $degreename->id)
                                                                        <br><strong>Degree Name:</strong>
                                                                        {{ $degreename->name }}
                                                                    @endif
                                                                @endforeach
                                                                <br>
                                                                @foreach ($majorsubs as $majorsub)
                                                                    @if ($pwdpinfo->majorsub == $majorsub->id)
                                                                        <br><strong>Major Subject:</strong>
                                                                        {{ $majorsub->name }}
                                                                    @endif
                                                                @endforeach
                                                                <br>

                                                                @foreach ($grades as $grade)
                                                                    @if ($pwdpinfo->grade == $grade->id)
                                                                        <br><strong>Grade:</strong>
                                                                        {{ $grade->name }}
                                                                    @endif
                                                                @endforeach
                                                            </td>

                                                            <th>Permanent Address:</th>
                                                            <td>{{ $pwdpinfo->paddress }} <br> <b>Phone no:</b>
                                                                {{ $pwdpinfo->phone }} </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Medical Report by:<br>
                                                                Doctor Name: {{ $pwdpinfo->docfname }}
                                                                {{ $pwdpinfo->doclname }} <br>
                                                                PMDC: {{ $pwdpinfo->pmdc }}</th>
                                                            {{-- code for multiple selection nature of d --}}
                                                            <td>
                                                                @foreach ($types as $type)
                                                                    @if ($pwdpinfo->typeofd == $type->id)
                                                                        <br><strong>Type of Disability:</strong>
                                                                        {{ $type->name }}
                                                                    @endif
                                                                @endforeach
                                                                @foreach ($causes as $cause)
                                                                    @if ($pwdpinfo->causeofd == $cause->id)
                                                                        <br><strong>Cause of Disability:</strong>
                                                                        {{ $cause->name }}
                                                                    @endif
                                                                @endforeach
                                                                @foreach ($natures as $nature)
                                                                    @if ($pwdpinfo->natureofd == $nature->id)
                                                                        <br><strong>Nature of Disability:</strong>
                                                                        {{ $nature->name }}
                                                                    @endif
                                                                @endforeach
                                                            </td>

                                                            <th>Medical Reports:</th>
                                                            <td colspan="3">
                                                                <a href="{{ asset('/uploadreports/' . $pwdpinfo->reportimage) }}"
                                                                    target="_blank">
                                                                    <img src="{{ asset('/uploadreports/' . $pwdpinfo->reportimage) }}"
                                                                        alt="Report Img Not Found {{ $pwdpinfo->reportimage }}"
                                                                        style="max-width:100px;" />
                                                                </a>
                                                                <br>
                                                                <a href="{{ asset('/uploadreports/' . $pwdpinfo->reportfile) }}"
                                                                    target="blank"
                                                                    alt=" File not Attached{{ $pwdpinfo->reportfile }}"
                                                                    style="max-width:100px;">Click here to view Medical
                                                                    Report</a>
                                                            </td>
                                                        </tr>

                                                    </tbody>
                                                </table>

                                                <input type="hidden" name="pwdpinfos_id"
                                                    value="{{ $pwdpinfo->pwdpinfos_id }}">
                                            @empty
                                                <p>No users</p>
                                                @endforelse

                                                <div class="form-group">

                                                    <b><label for="aprovince">Medical Board Province:</label></b>&nbsp&nbsp
                                                    @foreach ($assessmentreports as $assessmentreport)
                                                        @foreach ($provinces as $province)
                                                            @if ($assessmentreport->aprovince == $province->id)
                                                                <u>{{ $province->name }}</u>
                                                            @endif
                                                        @endforeach
                                                </div>
                                                <div class="form-group">
                                                    <b><label for="adistrict">Medical Board District:</label></b>&nbsp&nbsp
                                                    @foreach ($districts as $district)
                                                        @if ($assessmentreport->adistrict == $district->id)
                                                            <u>{{ $district->name }}</u>
                                                        @endif
                                                    @endforeach
                                                </div>
                                                <div class="form-group">
                                                    <b><label for="aboard">Medical Board:</label></b>&nbsp&nbsp
                                                    @foreach ($boards as $board)
                                                        @if ($assessmentreport->aboard == $board->id)
                                                            <u>{{ $board->name }}</u>
                                                        @endif
                                                    @endforeach
                                                </div>
                                                <div class="form-group">
                                                    <b><label for="aboard">Fit to Work:</label></b>&nbsp&nbsp
                                                    <u>{{ $assessmentreport->fittowork }}</u>

                                                </div>
                                                <div class="form-group">
                                                    <b><label for="aboard">if Fit Specify Job:</label></b>&nbsp&nbsp
                                                    <u>{{ $assessmentreport->fitjob }}</u>

                                                </div>

                                                <div class="form-group">
                                                    <b><label for="aboard">Training (If Any Required), Nature and
                                                            Duration:</label></b>&nbsp&nbsp
                                                    @if (is_numeric($assessmentreport->dtraining))
                                                        @foreach (App\Models\Tevta_training::all() as $key => $value)
                                                            @if ($value->ID == $assessmentreport->dtraining)
                                                                <u>{{ $value->Name }}</u>
                                                            @endif
                                                        @endforeach
                                                    @else
                                                        <u>{{ $assessmentreport->dtraining }}</u>
                                                    @endif
                                                </div>
                                                <div class="form-group">
                                                    <b><label for="aboard">Prosthesis (If any
                                                            Required):</label></b>&nbsp&nbsp

                                                    <u>
                                                        @foreach ($prosthesiss as $prosthesis)
                                                            @if ($pwdpinfo->prosthisis == $prosthesis->id)
                                                                {{ $prosthesis->name }}
                                                            @endif
                                                        @endforeach
                                                    </u>
                                                </div>
                                                <div class="form-group">
                                                    <b><label for="aboard">Protective Equipment (If Any) Recommended Avoid
                                                            Hazard:</label></b>&nbsp&nbsp
                                                    <u>
                                                        @foreach ($mequips as $mequip)
                                                            @if ($pwdpinfo->mequip == $mequip->id)
                                                                {{ $mequip->name }}
                                                            @endif
                                                        @endforeach
                                                    </u>
                                                </div>
                                                <div class="form-group">
                                                    <b><label for="aboard">Medical Treatment (If Any)
                                                            Recommended:</label></b>&nbsp&nbsp
                                                    <u>{{ $pwdpinfo->mtreat }}</u>

                                                </div>

                                                @if (Route::has('login'))
                                                    @auth

                                                        @if (auth()->user()->hasrole('DD'))
                                                            <p style="color:green">Reference to Letter No.
                                                                DGSW-PCRDP-DPMIS/2022-15202-15 Dated: 29<sup>th</sup> July
                                                                2022<br>
                                                                <a href="/taggingpostcss/Auto Generated instruction to DAB.pdf"
                                                                    target="_blank"> Cerificate</a> number generate
                                                                automatically
                                                            </p>
                                                            @if ($errors->any())
                                                                <h4>{{ $errors->first() }}</h4>
                                                            @endif
                                                            <div class="form-group">
                                                                <label for="adate" class="required">Registration No:</label>

                                                            </div>

                                                            <div class="row">
                                                                <div class="col-2">
                                                                    <p>PCRDP</p>

                                                                </div>

                                                                <div class="col-2">
                                                                    <input required type="text" value= "{{ $regdt }}"
                                                                        class="form-control" id="regdt" name="regdt"
                                                                        readonly>
                                                                </div>

                                                                <div class="col-2">

                                                                    <input required type="text" value="{{ $regds }}"
                                                                        class="form-control" id="regd" name="regd"
                                                                        readonly>
                                                                </div>
                                                                <div class="col-2">
                                                                    <input required type="text" value="{{ $regbs }}"
                                                                        class="form-control" id="regb" name="regb"
                                                                        readonly>
                                                                </div>

                                                                <div class="col-2">
                                                                    <p>-PB-</p>
                                                                </div>
                                                                <div class="col-2">
                                                                    <input required type="text" value="{{ $regn }}"
                                                                        class="form-control" id="regn"
                                                                        name="regn"readonly>
                                                                </div>
                                                                <div class="form-group">
                                                                    <label for="adate" class="required">Select
                                                                        Date:</label>

                                                                    <input type="date" required placeholder="select date"
                                                                        class="form-control" class='date' id="adate"
                                                                        name="adate">

                                                                </div>
                                                            </div>
                                                        @elseif(auth()->user()->hasrole('Vocational Trainer'))
                                                        @endif
                                                    @endauth
                                                @endif

                                                <input type="hidden" value="{{ $assessmentreport->aprovince }}"
                                                    class="form-control" id="aprovince" name="aprovince">
                                                <input type="hidden" value="{{ $assessmentreport->adistrict }}"
                                                    class="form-control" id="adistrict" name="adistrict">
                                                <input type="hidden" value="{{ $assessmentreport->aboard }}"
                                                    class="form-control" id="aboard" name="aboard">
                                                <input type="hidden" value="{{ $assessmentreport->regdep }}"
                                                    class="form-control" id="regdep" name="regdep">
                                                <input type="hidden" value="{{ $assessmentreport->regdepremarks }}"
                                                    class="form-control" id="regdepremarks" name="regdepremarks">
                                                <input type="hidden" value="{{ $assessmentreport->fittowork }}"
                                                    class="form-control" id="fittowork" name="fittowork">
                                                <input type="hidden" value="{{ $assessmentreport->fitjob }}"
                                                    class="form-control" id="fitjob" name="fitjob">
                                                <input type="hidden" value="{{ $assessmentreport->prosthesis }}"
                                                    class="form-control" id="prosthesis" name="prosthesis">
                                                <input type="hidden" value="{{ $assessmentreport->dtraining }}"
                                                    class="form-control" id="dtraining" name="dtraining">
                                                <input type="hidden" value="{{ $assessmentreport->equipment }}"
                                                    class="form-control" id="equipment" name="equipment">
                                                <input type="hidden" value="{{ $assessmentreport->mtreatment }}"
                                                    class="form-control" id="mtreatment" name="mtreatment">
                                                <input type="hidden" value="{{ $assessmentreport->cmdhq }}"
                                                    class="form-control" id="cmdhq" name="cmdhq">
                                                <input type="hidden" value="{{ $assessmentreport->cmdhqverified }}"
                                                    class="form-control" id="cmdhqverified" name="cmdhqverified">
                                                <input type="hidden" value="{{ $assessmentreport->reasoncmdhq }}"
                                                    class="form-control" id="reasoncmdhq" name="reasoncmdhq">
                                                <input type="hidden" value="{{ $assessmentreport->cmdhqdate }}"
                                                    class="form-control" id="cmdhqDate" name="cmdhqDate">
                                                <input type="hidden" value="{{ $assessmentreport->vocationalm }}"
                                                    class="form-control" id="vocationalm" name="vocationalm">
                                                <input type="hidden"
                                                    value="{{ $assessmentreport->vocationalmverified }}"
                                                    class="form-control" id="vocationalmverified"
                                                    name="vocationalmverified">
                                                <input type="hidden" value="{{ $assessmentreport->reasonvocationalm }}"
                                                    class="form-control" id="reasonvocationalm" name="reasonvocationalm">
                                                <input type="hidden" value="{{ $assessmentreport->vocationalmdate }}"
                                                    class="form-control" id="vocationalmDate" name="vocationalmDate">
                                                <input type="hidden" value="{{ $assessmentreport->technicalm }}"
                                                    class="form-control" id="technicalm" name="technicalm">
                                                <input type="hidden" value="{{ $assessmentreport->technicalmverified }}"
                                                    class="form-control" id="technicalmverified"
                                                    name="technicalmverified">
                                                <input type="hidden" value="{{ $assessmentreport->reasontechnicalm }}"
                                                    class="form-control" id="reasontechnicalm" name="reasontechnicalm">
                                                <input type="hidden" value="{{ $assessmentreport->technicalmdate }}"
                                                    class="form-control" id="technicalmDate" name="technicalmDate">
                                                <input type="hidden" value="{{ $assessmentreport->swofficer }}"
                                                    class="form-control" id="swofficer" name="swofficer">
                                                <input type="hidden" value="{{ $assessmentreport->swofficerverified }}"
                                                    class="form-control" id="swofficerverified" name="swofficerverified">
                                                <input type="hidden" value="{{ $assessmentreport->reasonswofficer }}"
                                                    class="form-control" id="reasonswofficer" name="reasonswofficer">
                                                <input type="hidden" value="{{ $assessmentreport->swofficerdate }}"
                                                    class="form-control" id="swofficerDate" name="swofficerDate">

                                                @if (auth()->user()->hasrole('thqswo'))
                                                    {{-- mso --}}
                                                    <div class="form-group">
                                                        <!-- ... (existing MSO fields) ... -->

                                                        <label style='text-align: center' class="required"><b>Verification
                                                                Section</b></label>
                                                        <div class="form-group">
                                                            <label for="swofficer" class="required">Medical Social Officer
                                                                (co.opt Member)
                                                                :</label>
                                                            <input type="text" placeholder="Enter Name"
                                                                class="form-control" id="swofficer" name="swofficer">
                                                            <div id="radio4">
                                                                <label for="swofficerverified"
                                                                    class="required">Verified</label>

                                                                <!-- If YES, SHOW Tevta and Labor FORM FIELDS -->
                                                                <input type="radio" name="swofficerverified"
                                                                    value="Yes" onchange="handleMSORadioChange(this)"
                                                                    autocomplete="off">Yes
                                                                <input type="radio" name="swofficerverified"
                                                                    value="No" onchange="handleMSORadioChange(this)"
                                                                    autocomplete="off">No<br>

                                                                <div id="reasonswofficer_div" style="display:none;">
                                                                    <input type="text" placeholder="Enter Reason"
                                                                        class="form-control" name="reasonswofficer"
                                                                        id="reasonswofficer" />
                                                                </div>
                                                            </div>
                                                        </div>

                                                        <input type="hidden" name="swofficerDate" id="swofficerDate"
                                                            value="{{ date('Y-m-d H:i:s') }}">
                                                    </div>

                                                    {{-- Tevta and Labor form fields --}}
                                                    <div id="tevtaLaborFields" style="display:none;">
                                                        {{-- Tevta form fields --}}
                                                        <div class="form-group">
                                                            <label for="dtraining" class="required"><b>Training (If Any
                                                                    Required), Nature and Duration:</b></label>
                                                            <select class="form-control" id="dtraining" name="dtraining">
                                                                <option disabled="true" value="">Select</option>
                                                                @foreach (App\Models\Tevta_training::all() as $key => $value)
                                                                    @if ($value->type_id == $pwdpinfo->typeofd)
                                                                        <option value="{{ $value->ID }}">
                                                                            {{ $value->Name }}</option>
                                                                    @endif
                                                                @endforeach
                                                            </select>
                                                        </div>

                                                        {{-- Labor form fields --}}
                                                        <label style='text-align: center' class="required"><b>Verification
                                                                Section</b></label>
                                                        <div class="form-group">
                                                            <label class="required">if Fit Specify Job</label>
                                                            <input name="fitjob" placeholder="Suitable Job"
                                                                id="fitjob" type="text" class="form-control"
                                                                autocomplete="fitjob">
                                                        </div>

                                                    </div>

                                                    <script>
                                                        function handleMSORadioChange(radio) {
                                                            var tevtaLaborFields = document.getElementById('tevtaLaborFields');
                                                            var reasonswofficerDiv = document.getElementById('reasonswofficer_div');

                                                            if (radio.value === 'Yes') {
                                                                tevtaLaborFields.style.display = 'block';
                                                            } else {
                                                                tevtaLaborFields.style.display = 'none';
                                                            }

                                                            if (radio.value === 'No') {
                                                                reasonswofficerDiv.style.display = 'block';
                                                            } else {
                                                                reasonswofficerDiv.style.display = 'none';
                                                            }
                                                        }
                                                    </script>
                                                @endif
                                                @endforeach
                                                <div> <button type="submit" class="btn btn-success"
                                                        style="margin-top:10px">
                                                        save data</button> </div>

                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    </div>


                    {{-- script for fit to job --}}
                    <script>
                        function handleLabourRadioChange(radio) {
                            if (radio.checked) {
                                var selectedValue = radio.value;
                                if (selectedValue === "Yes") {

                                    document.getElementById("reasonvocationalm_div").style.display = "none";
                                } else if (selectedValue === "VNo") {

                                    document.getElementById("reasonvocationalm_div").style.display = "block";
                                }
                            }
                        }
                    </script>
                    <script>
                        function handleMSRadioChange(radio) {
                            if (radio.checked) {
                                var selectedValue = radio.value;
                                if (selectedValue === "Yes") {

                                    document.getElementById("reasoncmdhq_div").style.display = "none";
                                } else if (selectedValue === "CNo") {

                                    document.getElementById("reasoncmdhq_div").style.display = "block";
                                }
                            }
                        }
                    </script>
                    <script>
                        // function handleMSORadioChange(radio) {
                        //     if (radio.checked) {
                        //         var selectedValue = radio.value;
                        //         if (selectedValue === "Yes") {

                        //             document.getElementById("reasonswofficer_div").style.display = "none";
                        //         } else if (selectedValue === "SNo") {

                        //             document.getElementById("reasonswofficer_div").style.display = "block";
                        //         }
                        //     }
                        // }
                    </script>
                    <script>
                        function handleTevtaRadioChange(radio) {
                            if (radio.checked) {
                                var selectedValue = radio.value;
                                if (selectedValue === "Yes") {

                                    document.getElementById("reasontechnicalm_div").style.display = "none";
                                } else if (selectedValue === "TNo") {

                                    document.getElementById("reasontechnicalm_div").style.display = "block";
                                }
                            }
                        }
                    </script>

                    <script>
                        function yesnoCheck(that) {

                            if (that.value == "Yes") {

                                //alert("check");

                                document.getElementById("ifYes").style.display = "block";

                            } else {

                                document.getElementById("fitjob").value == "";

                                document.getElementById("ifYes").style.display = "none";

                            }

                        }
                    </script>
                    {{-- script for province --}}
                    <script>
                        $(document).ready(function() {
                            var province_id = {{ $assessmentreport->aprovince }}
                            var bdistrict_value = 0;
                            var mboard_value = 0;
                            $.ajax({
                                url: "{{ url('get-bdistricts-by-province') }}",
                                type: "POST",
                                data: {
                                    province_id: province_id,
                                    _token: '{{ csrf_token() }}'
                                },
                                dataType: 'json',
                                success: function(result) {
                                    $('#adistrict').html('<option value="">Select District</option>');
                                    $.each(result.bdistricts, function(key, value) {
                                        if (province_id == value.id) {
                                            bdistrict_value = value.id;
                                            $("#adistrict").append('<option selected value="' + value.id +
                                                '">' + value.name + '</option>');
                                        } else {
                                            $("#adistrict").append('<option value="' + value.id + '">' + value
                                                .name + '</option>');
                                        }
                                    });
                                    $('#aboard').html('<option value="">Select District First</option>');
                                    $.ajax({
                                        url: "{{ url('get-mboards-by-bdistrict') }}",
                                        type: "POST",
                                        data: {
                                            bdistrict_id: bdistrict_value,
                                            _token: '{{ csrf_token() }}'
                                        },
                                        dataType: 'json',
                                        success: function(result) {
                                            $('#aboard').html(
                                                '<option value="">Select Medical Board</option>');
                                            $.each(result.mboards, function(key, value) {
                                                if (bdistrict_value == value.id) {
                                                    $("#aboard").append('<option selected value="' +
                                                        value.id + '">' + value.name +
                                                        '</option>');
                                                } else {
                                                    $("#aboard").append('<option value="' + value
                                                        .id + '">' + value.name + '</option>');
                                                }
                                            });

                                        }
                                    });
                                }
                            });
                            $('#aprovince').on('change', function() {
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
                                        $('#adistrict').html('<option value="">Select District</option>');
                                        $.each(result.bdistricts, function(key, value) {
                                            $("#adistrict").append('<option value="' + value.id + '">' +
                                                value.name + '</option>');
                                        });
                                        $('#aboard').html('<option value="">Select District First</option>');
                                    }
                                });
                            });
                            $('#adistrict').on('change', function() {
                                var bdistrict_id = this.value;
                                $("#aboard").html('');
                                $.ajax({
                                    url: "{{ url('get-mboards-by-bdistrict') }}",
                                    type: "POST",
                                    data: {
                                        bdistrict_id: bdistrict_id,
                                        _token: '{{ csrf_token() }}'
                                    },
                                    dataType: 'json',
                                    success: function(result) {
                                        $('#aboard').html('<option value="">Select Medical Board</option>');
                                        $.each(result.mboards, function(key, value) {
                                            $("#aboard").append('<option value="' + value.id + '">' +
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
            </div>

        </div>
        </div>




</x-app-layout>
