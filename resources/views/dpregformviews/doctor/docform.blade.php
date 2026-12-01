<!DOCTYPE html>
<html>

<head>

    {{-- code for multiple select options --}}
    {{-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.4/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.7.5/css/bootstrap-select.min.css">
<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.11.3/jquery.min.js"></script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.4/js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.7.5/js/bootstrap-select.min.js"></script> --}}

    {{-- end  code for multiple select options --}}

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

    <meta charset="utf-8">
    <title>Registration Form</title>
    <!-- Mobile Specific Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    {{-- bootstrap --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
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
    {{-- Code for asterisk --}}
    <style>
        .required:after {
            content: " *";
            color: red;
        }
    </style>
    {{-- end --}}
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

        holder select {

            padding: 1px 0px 1px 0px;

        }

        .error-message {
            color: red;
            display: none;
        }

        .hidden {
            display: none;
        }
    </style>
    <!-- <button> submit css -->
</head>

<body>

    <div class="page-content">
        <div class="wizard-v5-content">
            <div class="wizard-form">
                <div class="">
                    <div class="">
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
                        <form class="form-register" id="form-register" action="{{ route('medicalreport.store') }}" method="post" enctype="multipart/form-data">

                            <div id="form-total" class="form-total-docform">

                                <!-- SECTION 1 -->
                                <h2>
                                    <span class="step-icon"><i class="zmdi zmdi-check"></i></span>
                                    <span class="step-text">Personal Information</span>
                                </h2>
                                <section style="padding: 15px;">
                                    {{-- Personal information --}}
                                    <div class="inner">
                                        @if ($errors->any())
                                        <h4>{{ $errors->first() }}</h4>
                                        @endif
                                        @foreach ($pwdpinfo as $pwdpinfo)
                                        <input type="hidden" id="pwdpinfos_id" name="pwdpinfos_id" value="{{ $pwdpinfo->id }}">
                                        @endforeach
                                        @foreach ($docprofiles as $docprofile)
                                        <input type="hidden" name="docprofile_id" value="{{ $docprofile->id }}">
                                        @endforeach
                                        @foreach ($adate as $adate)
                                        <input type="hidden" name="boardnum" value="{{ $adate->adate }}">
                                        <input type="hidden" name="boarddate" value="{{ $adate->ddate }}">
                                        <input type="hidden" name="board_id" value="{{ $adate->aboard }}">
                                        <input type="hidden" name="district" value="{{$adate->adistrict}}">
                                        <input type="hidden" name="province" value="{{$adate->aprovince}}">
                                        @endforeach
                                        @if($tevta == 'No')
                                        <input type="hidden" name="technicalm" value="Absent">
                                        <input type="hidden" name="technicalmverified" value="Yes">
                                        @endif
                                        @if($labor == 'No')
                                        <input type="hidden" name="vocationalm" value="Absent">
                                        <input type="hidden" name="vocationalmverified" value="Yes">
                                        @endif
                                        <div class="form-row">
                                            <div class="form-holder">

                                                <label for="docfname" class="required">Doctor First Name:</label>
                                                <input type="text" placeholder="Please enter your firstname" class="form-control" id="docfname" name="docfname" autocomplete="off" required>
                                            </div>
                                            <div class="form-holder">
                                                <label for="doclname" class="required">Doctor Last Name:</label>
                                                <input type="text" placeholder="Please enter your lastname" class="form-control" id="doclname" name="doclname" autocomplete="off" required>
                                            </div>
                                        </div>

                                        <div class="form-row form-row-date">
                                            <div class="form-holder form-holder-2">
                                                <label for="pmdc" class="required">PMDC no:</label>
                                                <input type="text" name="pmdc" autocomplete="off" required>
                                            </div>
                                        </div>

                                        <div class="form-row">
                                            <div class="form-holder form-holder-2">
                                                <label for="docdate" class="required">Date:</label>
                                                <input type="date" placeholder="select date" class="form-control" id="docdate" name="docdate" autocomplete="off" required>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label for="regdep" style="color:white;" class="required">Select Any Option</label><br>
                                            <label style="color:white;" id="label1">
                                                <input type="radio" onchange="yesnoCheck(this);" name="regdep" value="Disabled" onclick="selectedRadio()" autocomplete="off" id="regdep" style="color:white;" required> Disabled</label><br>
                                            <label style="color:white;">
                                                <input type="radio" onchange="yesnoCheck(this);" name="regdep" value="Not Disabled" onclick="selectedRadio()" autocomplete="off" id="regdep" required> Not Disabled</label>


                                        </div>

                                        <div class="form-row">

                                            <div class="form-holder form-holder-2">

                                                <label for="typeofd" class="required">Select Type of

                                                    Disability</label>

                                                <select style="padding:0px 5px;height: 40px;" onchange="myChangeFunction(this)" class="" id="typeofd" name="typeofd" required>

                                                    <option value="">Select main Disability</option>

                                                    @foreach (App\Models\Type::all() as $key => $value)

                                                    @if($value->name !== 'Not Disabled')

                                                    <option value="{{ $value->id }}" required>

                                                        {{ $value->name }}

                                                    </option>
                                                    @endif

                                                    @endforeach

                                                </select>


                                            </div>

                                        </div>
                                        <script>
                                            function myChangeFunction(that) {
                                                if (that.value == "10") {
                                                    var input2 = document.getElementById('natureofd');
                                                    var input1 = document.getElementById('typeofd');
                                                    console.log(input2);
                                                }
                                            }
                                        </script>

                                        <div class="form-row">

                                            <div class="form-holder form-holder-2">

                                                <label for="causeofd" class="required">Select Cause of

                                                    Disability</label>

                                                <select style="padding:0px 5px;" onchange="yesnoCheck(this);" class="form-control" id="causeofd" name="causeofd" required>

                                                </select>

                                                <div id="ifYes" style="display: none;" class="mt-2 mb-1">

                                                    <input type="text" placeholder="Please enter Suggest Cause" class="form-control" id="suggestcause" name="suggestcause" autocomplete="off">

                                                </div>

                                                <script>
                                                    function yesnoCheck(that) {


                                                        if (that.value == "229" || that.value == "230" || that.value == "231" || that.value == "232" || that.value == "233" || that.value == "234" || that.value == "235" || that.value == "236" || that.value == "237") {

                                                            document.getElementById("ifYes").style.display = "block";

                                                            document.getElementById("disabled_fit").style.display = "none";

                                                        } else {

                                                            document.getElementById("ifYes").style.display = "none";

                                                            document.getElementById("disabled_fit").style.display = "block";



                                                        }

                                                    }
                                                </script>


                                            </div>

                                        </div>
                                        <div class="form-row">
                                            <div class="form-holder form-holder-2">
                                                <label for="causeofdreason" class="required">Reason of Cause</label>
                                                <select name="causeofdreason" id="causeofdreason" class="form-control" autocomplete="off" style="padding: 2px;" required>
                                                    <option value="" selected>Select Reason of Cause</option>
                                                    <option value="Genetic Issues">Genetic Issues</option>
                                                    <option value="Cousin Marriages">Cousin Marriages</option>
                                                    <option value="Accidental">Accidental</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-holder form-holder-2">
                                                <label for="natureofd" class="required">Select Nature of Disability
                                                </label>
                                                <select style="padding:0px 5px;" onchange="myChangeFunction(this)" class="form-control" id="natureofd" name="natureofd">

                                                </select>
                                            </div>
                                        </div>



                                        <div class="form-row">
                                            <div class="form-holder form-holder-2">
                                                <label for="prothisis" class="required">Select Prosthesis </label>
                                                <select class="form-control" style="padding:0px 5px;" id="prosthisis" name="prosthisis">
                                                </select>
                                            </div>
                                        </div>


                                        <div class="form-row">
                                            <div class="form-holder form-holder-2">
                                                <label for="mequip" class="required">Select Protective/Supportive
                                                    Equipment</label>
                                                <select class="form-control" style="padding:0px 5px;" id="mequip" name="mequip">
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-row form-row-date">
                                            <div class="form-holder form-holder-2">
                                                <label for="mtreat" class="required">Recommended Medical
                                                    Treatment:</label>
                                                <input type="text" placeholder="Please enter Recommended Treatment" class="form-control" id="mtreat" name="mtreat" autocomplete="off">
                                            </div>
                                        </div>

                                        <div class="form-row form-row-date notdisrmk" id="notdisrmk">
                                            <div class="form-holder form-holder-2">
                                                <label for="mtreat" class="required">Not-Disabled Remarks:</label>
                                                <textarea name="notDisRemarks" id="notDisRemarks" class="form-control" rows="4"></textarea>
                                            </div>
                                        </div>
                                        <style>
                                            #notdisrmk,
                                            .notdisrmk {
                                                display: none;
                                            }
                                        </style>
                                        <div>

                                            <label class="required" style="color:white;">Fit to Work </label>

                                        </div>




                                        <div class="col-5">

                                            <div class="form-check form-check-inline">
                                                <label class="form-check-label" for="Yes" style="color:white;">
                                                    <input onchange="yesnoCheck(this);" class="form-check-input" name="fittowork" type="radio" id="fittowork" value="Yes" autocomplete="Yes" autofocus required="" required>

                                                    {{ __('Yes') }}</label>

                                            </div>

                                            <div class="form-check form-check-inline">
                                                <label class="form-check-label" for="No" style="color:white;">
                                                    <input onclick="document.getElementById('fitjob'.value = 'N/A')" class="form-check-input" onchange="yesnoCheck(this);" name="fittowork" type="radio" id="fittowork" value="No" autocomplete="No" autofocus>

                                                    {{ __('No') }}</label>



                                            </div>

                                            @error('fittowork')

                                            <span class="invalid-feedback" role="alert">

                                                <strong>{{ $message }}</strong>

                                            </span>

                                            @enderror


                                            <div id="reg1">
                                                <label for="regdep" style="color:white;" class="form-row">Registration No:</label>



                                                <div class="form-row">

                                                    <div class="col-18">
                                                        <div class="col-3">
                                                            <input required type="text" value="{{$regdt}}" id="dabtab" name="dabtab" readonly>
                                                        </div>
                                                        <div class="col-3">
                                                            <input required type="text" value="{{$regds}}" id="distteh" name="distteh" readonly>
                                                        </div>
                                                        <div class="col-3">
                                                            <input required type="text" value="{{$regbs}}" id="board" name="board" readonly>
                                                        </div>
                                                        <div class="col-3">
                                                            <input required type="text" value="{{$regn}}" id="regn" name="regn" readonly>
                                                        </div>
                                                    </div>
                                                </div>



                                            </div>


                                            @csrf
                                        </div>
                                </section>
                                <!-- SECTION 4 -->
                                <h2>
                                    <span class="step-icon"><i class="zmdi zmdi-check"></i></span>
                                    <span class="step-text">Files</span>
                                </h2>
                                <section style="padding: 15px;">

                                    <body style="background: #fff;">
                                        <div class="container">
                                            <div class="row">
                                                <h4 style="color: #fff;" class="required">Choose Report in JPEG/PNG
                                                </h4>
                                                <input type="file" id="reportimage" name="reportimage" onchange="previewFile(this);validateFile(event, this)" accept=".pdf,.png,.jpeg,.jpg"/>
                                                <img id="previewImgcb" style="color: white;" alt="profile image" style="max-width: 130px; margin-top: 20px;" />


                                                <h4 style="color: #fff;" class="required">Please Upload Medical Report
                                                </h4>

                                                <input type="file" id="reportfile" name="reportfile" accept=".pdf,.png,.jpeg,.jpg" onchange="validateFile(event, this)">

                                                <input type="hidden" id="reportfile2" name="reportfile2">


                                            </div>
                                        </div>
                            </div>
                    </div>
                    <div>
                        </section>
                        @if (session('status'))
                        <h6 class="alert alert-success">{{ session('status') }}</h6>
                        @endif
                        <p align="center">
                            <button type="submit" class="button button1" id="submit_form" onclick="validateForm(event)">Submit Form</button>


                            <!-- 10-01-23 -->
                        <div style="border-top: 2px solid white;">



                        </div>



                        <div class="" style="width: 600px">

                            <label for="" class="ml-5 mr-5 mt-2" style="color: #fff;">If you face any problem in Medical Report Disability (type, cause, nature) then you can refer your case to PAC committee, wait till the process completion.</label>

                        </div>

                        <p align="center">

                            <button type="button" class="button button1" data-toggle="modal" data-target="#exampleModalCenter">

                                Instruction

                            </button>

                            <button type="button" class="button button1" data-toggle="modal" data-target="#remarkModel" data-whatever="Remark">

                                Referral Case

                            </button>

                            {{-- instruction for reference --}}

                        <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">

                            <div class="modal-dialog modal-dialog-centered" role="document">

                                <div class="modal-content">

                                    <div class="modal-header">

                                        <h5 class="modal-title" id="exampleModalLongTitle">Information required for Referral Case</h5>

                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">

                                            <span aria-hidden="true">&times;</span>

                                        </button>

                                    </div>

                                    <div class="modal-body">

                                        <ol>

                                            <li>

                                                Doctor First Name

                                            </li>

                                            <li>

                                                Doctor Last Name

                                            </li>

                                            <li>

                                                PMDC No.

                                            </li>

                                            <li>

                                                Date

                                            </li>

                                            <li>

                                                Select Type of disability

                                            </li>

                                        </ol>

                                    </div>

                                </div>

                            </div>

                        </div>

                        {{-- end instruction --}}

                        <div class="modal fade" id="remarkModel" tabindex="-1" role="dialog" aria-labelledby="remarkModel" aria-hidden="true">

                            <div class="modal-dialog" role="document">

                                <div class="modal-content">

                                    <div class="modal-header">

                                        <h5 class="modal-title" id="">Referral Case</h5>

                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">

                                            <span aria-hidden="true">&times;</span>

                                        </button>

                                    </div>

                                    <div class="modal-body">

                                        <div class="form-group">

                                            <label for="recipient-name" class="col-form-label">Remarks as Reason:</label>

                                            <textarea name="remarks" id="remarks" class="form-control" rows="5"></textarea>

                                        </div>

                                        <div class="form-group">

                                            <label for="message-text" class="col-form-label required">Attachment (Compulsory):</label>

                                            <input type="file" name="attachment" id="attachment" class="form-control" accept=".pdf,.png,.jpeg,.jpg" onchange="validateFile(event, this)">
                                            <span><b>Note:</b>Attach Medical report (with query) with relevant doctor's sign & stamp ...!</span>
                                        </div>

                                        <div class="modal-footer">

                                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>

                                            <button type="button" onclick="submitForm('submit2')" class="btn btn-success">Submit Referral

                                                Case</button>

                                        </div>

                                        <script>
                                            // Function to submit the form based on button clicked
                                            function submitForm(submitType) {
                                                var form = document.getElementById('form-register');
                                                var field1 = form.elements['attachment'].value;
                                                var isValid = true;

                                                if (submitType === 'submit2') {
                                                    if (!field1) {
                                                        isValid = false;
                                                    }
                                                }
                                                if (isValid) {
                                                    form.submit();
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
                                    </div>

                                </div>

                            </div>

                        </div>

                        <script>
                            $('#remarkModel').on('show.bs.modal', function(event) {

                                var button = $(event.relatedTarget)

                                var recipient = button.data('whatever')

                                var modal = $(this)

                                modal.find('.modal-title').text('New message to ' + recipient)

                                modal.find('.modal-body input').val(recipient)

                            });
                        </script>

                        </p>

                    </div>

                </div>

            </div>

        </div>

        </form>


        @php
        $hasThqswoRole = auth()->user()->hasRole('thqswo');
        @endphp
        <!-- 10-1 -->
        <script>
            const initialState = {
                typeofd: $('#typeofd').html(),
                causeofd: $('#causeofd').html(),
                causeofdreason: $('#causeofdreason').html(),
                regn: $('#regn').is(':visible'),
                board: $('#board').is(':visible'),
                distteh: $('#distteh').is(':visible'),
                dabtab: $('#dabtab').is(':visible'),
                notdisrmk: $('#notdisrmk').is(':visible'),
                notDisRemarks: $('#notDisRemarks').is(':visible'),
                natureofd: $("#natureofd").is(':visible'),
                prosthisis: $("#prosthisis").is(':visible'),
                mequip: $("#mequip").is(':visible'),
                mtreat: $("#mtreat").is(':visible'),

                fitToWork: $('input[name="fittowork"]').map(function() {
                    return {
                        value: this.value,
                        checked: this.checked
                    };
                }).get(),
            };

            function resetToInitialState() {
                $('#typeofd').html(initialState.typeofd);
                $('#causeofd').html(initialState.causeofd);
                $('#causeofdreason').html(initialState.causeofdreason);

                $('#natureofd').html(initialState.natureofd);
                $('#prosthisis').html(initialState.prosthisis);
                $('#mequip').html(initialState.mequip);
                $('#mtreat').html(initialState.mtreat);

                $('#regn').toggle(initialState.regn);
                $('#board').toggle(initialState.board);
                $('#distteh').toggle(initialState.distteh);
                $('#dabtab').toggle(initialState.dabtab);

                $('#notdisrmk').toggle(initialState.notdisrmk);
                $('#notDisRemarks').toggle(initialState.notDisRemarks);

                $('input[name="fittowork"]').prop('checked', false);
                $('input[name="fittowork"][value="No"]').closest('.form-check-inline').show();
            }


            function selectedRadio() {
                var radioButtonValue = document.querySelector('input[name="regdep"]:checked').value;
                if (radioButtonValue == "Not Disabled") {
                    $("#regn").hide();
                    $("#board").hide();
                    $("#distteh").hide();
                    $("#dabtab").hide();

                    $('#typeofd').html(
                        '<option value="10">Not Disabled</option>');
                    $('.notdisrmk').show();

                    $('#causeofd').html(
                        '<option value="10">Not Disabled</option>');
                    $('.notdisrmk').show();
                    $('#causeofdreason').html(
                        '<option value="10">Not Disabled</option>');
                    $('#natureofd').html(
                        '<option value="10">Not Disabled</option>');
                    $('#prosthisis').html(
                        '<option value="13">Not Disabled</option>');
                    $('#mequip').html(
                        '<option value="44">Not Disabled</option>');
                    $('#mtreat').html(
                        '<option value="10">Not Disabled</option>');

                    $('.notdisrmk').show();

                    $('input[name="regdep"][value="Not Disabled"]').prop('checked', true);

                    $('input[name="fittowork"][value="Yes"]').prop('checked', true);

                    $('input[name="fittowork"][value="No"]').closest('.form-check-inline').hide();

                    var x = document.querySelector('input[name="regdep"]:checked').value;
                    if (x == 'Not Disabled') {
                        document.getElementById("notdisrmk").style.display = "block";
                        document.getElementById("notDisRemarks").style.display = "block";
                    } else {
                        document.getElementById("notdisrmk").style.display = "none";
                        document.getElementById("notDisRemarks").style.display = "none";
                    }
                } else {
                    $("#regn").show();
                    $("#board").show();
                    $("#distteh").show();
                    $("#dabtab").show();


                    resetToInitialState();


                }
            };
        </script>


        <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>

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


<script>
    const hasThqswoRole = @json($hasThqswoRole);
    console.log(hasThqswoRole);

    function validateForm(event) {

        console.log("clicked");
        event.preventDefault();
        const reportImage = document.getElementById('reportimage').files.length;
        const reportFile = document.getElementById('reportfile').files.length;

        const radioGroup = document.querySelectorAll('input[name="regdep"]');
        let radioSelected = Array.from(radioGroup).some(radio => radio.checked);

        if (!radioSelected) {
            alert('Please select Disabled or not option.');
            return false;
        }

        const fitToWorkGroup = document.querySelectorAll('input[name="fittowork"]');
        let fitToWorkSelected = Array.from(fitToWorkGroup).some(radio => radio.checked);

        if (!fitToWorkSelected) {
            alert('Please select Fit to work or not option.');
            return false;
        }


        if (hasThqswoRole) {
            if (reportImage != 0 || reportFile != 0) {
                document.getElementById('form-register').submit();
            } else {
                alert('Please choose at least one attachment (JPEG/PNG or Medical Report).');
                return false;
            }
        } else {

            document.getElementById('form-register').submit();

        }

        return true;
    }
</script>
<script>
    $(document).ready(function() {
        $('#typeofd').on('change', function() {
            var type_id = this.value;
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
                    if (type_id == "10") {
                        $('#causeofd').html(
                            '<option value="10">Not Disabled</option>');
                        $('.notdisrmk').show();
                        $('#causeofdreason').html(
                            '<option value="Not Disabled">Not Disabled</option>');
                        $('.notdisrmk').show();

                        $('input[name="regdep"][value="Not Disabled"]').prop('checked', true);

                        $('input[name="fittowork"][value="Yes"]').prop('checked', true);

                        $('input[name="fittowork"][value="No"]').closest('.form-check-inline').hide();
                        document.getElementById('label1').style.display = "none";

                        document.getElementById('reg1').style.display = "none";

                    } else {
                        $('#causeofd').html(
                            '<option value="">Select Cause of Disability</option>');
                        $.each(result.causes, function(key, value) {
                            $("#causeofd").append('<option value="' + value.id + '">' +
                                value.name + '</option>');
                            $('input[name="regdep"][value="Not Disabled"]').prop('checked', false);
                            $('input[name="fittowork"][value="Yes"]').prop('checked', false);
                            $('input[name="fittowork"][value="No"]').closest('.form-check-inline').show();
                            document.getElementById('label1').style.display = "block";

                            document.getElementById('reg1').style.display = "block";
                            $('.notdisrmk').hide();
                        });
                    }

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
                    if (type_id == "10") {

                        $('#natureofd').html('<option value="10">Not Disabled</option>');
                        $('.notdisrmk').show();

                        $('input[name="regdep"][value="Not Disabled"]').prop('checked', true);

                        $('input[name="fittowork"][value="Yes"]').prop('checked', true);

                        $('input[name="fittowork"][value="No"]').closest('.form-check-inline').hide();
                        $('input[name="regdep"][value="Disabled"]').closest('.form-check-inline').hide();
                    } else {
                        $('#natureofd').html(
                            '<option value="">Select Nature of Disability</option>');
                        $.each(result.natures, function(key, value) {
                            $("#natureofd").append('<option value="' + value.id + '">' +
                                value.name + '</option>');
                            $('input[name="regdep"][value="Not Disabled"]').prop('checked', false);
                            $('input[name="fittowork"][value="Yes"]').prop('checked', false);
                            $('input[name="fittowork"][value="No"]').closest('.form-check-inline').show();
                            document.getElementById('label1').style.display = "block";
                            document.getElementById('reg1').style.display = "block";
                            $('.notdisrmk').hide();
                        });
                    }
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
                    if (type_id == "10") {
                        $('#prosthisis').html('<option value="13">Not Disabled</option>');
                        $('.notdisrmk').show();

                        $('input[name="regdep"][value="Not Disabled"]').prop('checked', true);

                        $('input[name="fittowork"][value="Yes"]').prop('checked', true);

                        $('input[name="fittowork"][value="No"]').closest('.form-check-inline').hide();

                    } else {
                        $('#prosthisis').html('<option value="">Select Prosthesis</option>');
                        $.each(result.prothesiss, function(key, value) {
                            $("#prosthisis").append('<option value="' + value.id +
                                '">' + value.name + '</option>');
                            $('input[name="regdep"][value="Not Disabled"]').prop('checked', false);
                            $('input[name="fittowork"][value="Yes"]').prop('checked', false);
                            document.getElementById('label1').style.display = "block";
                            document.getElementById('reg1').style.display = "block";
                            $('.notdisrmk').hide();
                            $('input[name="fittowork"][value="No"]').closest('.form-check-inline').show();
                        });
                    }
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
                    if (type_id == "10") {
                        $('#mtreat').html('<option value="10">Not Disabled</option>');
                        $('.notdisrmk').show();

                        $('input[name="regdep"][value="Not Disabled"]').prop('checked', true);

                        $('input[name="fittowork"][value="Yes"]').prop('checked', true);

                        $('input[name="fittowork"][value="No"]').closest('.form-check-inline').hide();
                        // $('input[name="regdep"][value="Disabled"]').closest('.form-group').hide();
                        $('input[name="regdep"][value="Disabled"]').closest('.form-group.value').hide();



                    } else {
                        $('#mtreat').html('<option value="">Select Medical Treatment</option>');
                        $.each(result.mtreatments, function(key, value) {
                            $("#mtreat").append('<option value="' + value.id + '">' +
                                value.name + '</option>');
                            $('input[name="regdep"][value="Not Disabled"]').prop('checked', false);
                            $('input[name="fittowork"][value="Yes"]').prop('checked', false);
                            $('input[name="fittowork"][value="No"]').closest('.form-check-inline').show();
                            document.getElementById('label1').style.display = "block";
                            document.getElementById('reg1').style.display = "block";
                            $('.notdisrmk').hide();
                        });
                    }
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
                    if (type_id == "10") {
                        $('#mequip').html(
                            '<option value="44">Not Disabled</option>');
                        $('.notdisrmk').show();

                        $('input[name="regdep"][value="Not Disabled"]').prop('checked', true);

                        $('input[name="fittowork"][value="Yes"]').prop('checked', true);

                        $('input[name="fittowork"][value="No"]').closest('.form-check-inline').hide();
                    } else {
                        $('#mequip').html(
                            '<option value="">Select Medical Equipments</option>');
                        $.each(result.mequipments, function(key, value) {
                            $("#mequip").append('<option value="' + value.id + '">' +
                                value.name + '</option>');
                            document.getElementById('label1').style.display = "block";
                            document.getElementById('reg1').style.display = "block";
                            $('input[name="regdep"][value="Not Disabled"]').prop('checked', false);
                            $('input[name="fittowork"][value="Yes"]').prop('checked', false);
                            $('input[name="fittowork"][value="No"]').closest('.form-check-inline').show();

                            $('.notdisrmk').hide();
                        });
                    }
                }
            });
        });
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