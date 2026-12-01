<!DOCTYPE html>
<html>

<head>


    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

    <meta charset="utf-8">
    <title>Registration Form</title>
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <!-- Font-->
    <link rel="stylesheet" type="text/css" href="/css/nunito-font.css">
    <link rel="stylesheet" type="text/css"
        href="/fonts/material-design-iconic-font/css/material-design-iconic-font.min.css">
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
                        <form class="form-register" id="form-register" action="{{ route('spoldsave.show', $id) }}"
                            method="post" enctype="multipart/form-data">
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
                                        @auth
                                            <input type="hidden" name="docfname" id="docfname"
                                                value="{{ auth()->user()->name }}">
                                            <input type="hidden" name="doclname" id="doclname" value="Service Provider">
                                            <input type="hidden" name="pmdc" id="pmdc"
                                                value="{{ auth()->user()->cnic }}">
                                        @endauth
                                       
                                        <input type="hidden" name="cmdhq" value="MS" id="cmdhq">
                                        <input type="hidden" name="cmdhqverified" value="Yes" id="cmdhqverified">
                                        <input type="hidden" name="vocationalm" value="Labour" id="vocationalm">
                                        <input type="hidden" name="vocationalmverified" value="Yes"
                                            id="vocationalmverified">
                                        <input type="hidden" name="technicalm" value="Tevta" id="technicalm">
                                        <input type="hidden" name="technicalmverified" value="Yes"
                                            id="technicalmverified">
                                        <input type="hidden" name="swofficer" value="MSO" id="swofficer">
                                        <input type="hidden" name="swofficerverified" value="Yes"
                                            id="swofficerverified">

                                        @foreach ($doc as $doc)
                                            <div class="row justify-content-center">
                                                <iframe
                                                    src="{{ asset('/uploads/oldcertificateimg/' . $doc->attachment_dc) }}"
                                                    width="120%" height="100%">
                                                    This browser does not support PDFs. Please download the PDF to view
                                                    it: <a href="{{ asset('folder/file_name.pdf') }}">Download PDF</a>
                                                </iframe>
                                            </div>

                                            <input type ="hidden" name = "mboard_id" value="{{ $doc->mboard_id }}">
                                            <input type ="hidden" name = "profilepic" value="{{ $doc->profilepic }}">
                                            <input type ="hidden" name = "name" value="{{ $doc->name }}">
                                            <input type ="hidden" name = "father_spouse_name" value="{{ $doc->father_spouse_name }}">
                                            <input type ="hidden" name = "relationship" value="{{ $doc->relationship }}">
                                            <input type ="hidden" name = "gender" value="{{ $doc->gender }}">
                                            <input type ="hidden" name = "dob" value="{{ $doc->dob }}">
                                            <input type ="hidden" name = "maritalstatus" value="{{ $doc->maritalstatus }}">
                                            <input type ="hidden" name = "religion" value="{{ $doc->religion }}">
                                            <input type ="hidden" name = "paddress" value="{{ $doc->paddress }}">
                                            <input type ="hidden" name = "ppaddress" value="{{ $doc->ppaddress }}">
                                            <input type ="hidden" name = "qualification" value="{{ $doc->qualification }}">
                                            <input type ="hidden" name = "nationality" value="{{ $doc->nationality }}">
                                            <input type ="hidden" name = "phone" value="{{ $doc->phone }}">
                                            <input type ="hidden" name = "fitjob" value="{{ $doc->fitjob }}">
                                            <input type ="hidden" name = "province" value="{{ $doc->province }}">
                                            <input type ="hidden" name = "division" value="{{ $doc->division }}">
                                            <input type ="hidden" name = "district" value="{{ $doc->district }}">
                                            <input type ="hidden" name = "tehsil" value="{{ $doc->tehsil }}">
                                            <input type ="hidden" name = "regdate" value="{{ $doc->regdate }}">
                                            <input type ="hidden" name = "source" value="{{ $doc->source }}">
                                            {{-- <input type ="hidden" name = "cause" value="{{ $doc->cause }}">
                                            <input type ="hidden" name = "typeofd" value="{{ $doc->type }}">
                                            <input type ="hidden" name = "nature" value="{{ $doc->nature }}"> --}}
                                            <input type ="hidden" name = "tehsil" value="{{ $doc->tehsil }}">
                                            <input type ="hidden" name = "regnum" value="{{ $doc->regnum }}">
                                            <input type ="hidden" name = "regn" value="{{ $doc->regn }}">
                                            <input type ="hidden" name = "regb" value="{{ $doc->regb }}">
                                            <input type ="hidden" name = "cnic_belong" value="{{ $doc->cnic_belong }}">
                                            <input type ="hidden" name = "fittowork" value="{{ $doc->fittowork }}">
                                            <input type ="hidden" name = "dtraining" value="{{ $doc->dtraining }}">
                                            <input type ="hidden" name = "cnic" value="{{ $doc->cnic }}">
                                            <input type ="hidden" name = "crms" value="{{ $doc->crms }}">


                                            {{-- <input type ="hidden" name = "pwdpinfos_id"
                                                value="{{ $doc->pwdpinfos_id }}"> --}}
                                        @endforeach
                                       
                                        <div class="form-row">
                                            <div class="form-holder form-holder-2">
                                                <label for="typeofd" class="required">Select Type of
                                                    Disability</label>
                                                <select class="form-control" id="typeofd" name="typeofd">
                                                    <option value="">Select main Disability</option>
                                                    @foreach (App\Models\Type::all() as $key => $value)
                                                        <option value="{{ $value->id }}">{{ $value->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                        @auth
                                            @if (auth()->user()->id == '16830' ||
                                                    auth()->user()->id == '135716' ||
                                                    auth()->user()->id == '140338' ||
                                                    auth()->user()->id == '140420' ||
                                                    auth()->user()->id == '145683' ||
                                                    auth()->user()->id == '145692')
                                                <div class="form-row">
                                                    <div class="form-holder form-holder-2">
                                                        <label for="causeofd" class="required">Select Cause of
                                                            Disability</label>
                                                        <select class="form-control" id="causeofd" name="causeofd">
                                                        </select>
                                                    </div>
                                                </div>
                                            @else
                                                <input type="hidden" id="causeofd" name="causeofd" value="Not Fill">
                                            @endif
                                        @endauth
                                        
                                        <div class="form-row">
                                            <div class="form-holder form-holder-2">
                                                <label for="natureofd" class="required">Select Nature of Disability
                                                </label>
                                                <select class="form-control" id="natureofd" name="natureofd">
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-row">
                                            <div class="form-holder form-holder-2">
                                                <label for="prosthisis" class="required">Select Prosthisis
                                                </label>
                                                <select class="form-control" id="prosthisis" name="prosthisis">
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-row">
                                            <div class="form-holder form-holder-2">
                                                <label for="mequip" class="required">Select Equipment
                                                </label>
                                                <select class="form-control" id="mequip" name="mequip">
                                                </select>
                                            </div>
                                        </div>

                                         {{-- Training --}}

                                         <div>
                                            <label style="color: white;">Need Training</label>
                                        </div>

                                        <div class="form-check form-check-inline">
                                            <input onchange="yesnoCheck(this);" class="form-check-input"
                                                name="training" type="radio" id="training"
                                                value="Yes"autocomplete="Yes" autofocus>

                                            <label style="color: white;" class="form-check-label"
                                                for="Yes">{{ __('Yes') }}</label>
                                        </div>

                                        <div class="form-check form-check-inline" style="margin-bottom: 15px;">
                                            <input onclick="document.getElementById('treat'.value = 'N/A')"
                                                class="form-check-input"onchange="yesnoCheck(this);"
                                                name="training" type="radio" id="training" value="No"
                                                autocomplete="No" autofocus>
                                            <label style="color: white;"
                                                class="form-check-label"for="No">{{ __('No') }}</label>
                                        </div>

                                        {{-- fit job --}}
                                        

                                        {{-- <div class="form-row">
                                            <div class="form-holder form-holder-2">
                                                <label for="training" class="required">Need Training
                                                </label>
                                                <select class="form-control" id="training" name="training">
                                                </select>
                                            </div>
                                        </div> --}}

                                        {{-- <div class="form-row">
                                            <div class="form-holder form-holder-2">
                                                <label for="mtreat" class="mtreat">Select Treatment
                                                </label>
                                                <select class="form-control" id="mtreat" name="mtreat">
                                                </select>
                                            </div>
                                        </div> --}}

                                        {{-- Treatment --}}

                                        <div>
                                            <label style="color: white;">Need Treatment</label>
                                        </div>

                                        <div class="form-check form-check-inline">
                                            <input onchange="yesnoCheck(this);" class="form-check-input"
                                                name="treat" type="radio" id="treat"
                                                value="Yes"autocomplete="Yes" autofocus>

                                            <label style="color: white;" class="form-check-label"
                                                for="Yes">{{ __('Yes') }}</label>
                                        </div>

                                        <div class="form-check form-check-inline" style="margin-bottom: 15px;">
                                            <input onclick="document.getElementById('treat'.value = 'N/A')"
                                                class="form-check-input"onchange="yesnoCheck(this);"
                                                name="treat"type="radio" id="treat" value="No"
                                                autocomplete="No" autofocus>
                                            <label style="color: white;"
                                                class="form-check-label"for="No">{{ __('No') }}</label>
                                        </div>

                                        {{-- fit job --}}

                                        <div>
                                            <label style="color: white;">Fit Job</label>
                                        </div>

                                        <div class="form-check form-check-inline">
                                            <input onchange="yesnoCheck(this);" class="form-check-input"
                                                name="fitjob" type="radio" id="fitjob"
                                                value="Yes"autocomplete="Yes" autofocus>

                                            <label style="color: white;" class="form-check-label"
                                                for="Yes">{{ __('Yes') }}</label>
                                        </div>

                                        <div class="form-check form-check-inline" style="margin-bottom: 15px;">
                                            <input onclick="document.getElementById('fitjob'.value = 'N/A')"
                                                class="form-check-input"onchange="yesnoCheck(this);"
                                                name="fitjob"type="radio" id="fitjob" value="No"
                                                autocomplete="No" autofocus>
                                            <label style="color: white;"
                                                class="form-check-label"for="No">{{ __('No') }}</label>
                                        </div>


                                        <div>
                                            <label style="color: white;">Fit to Work</label>
                                        </div>

                                        <div class="col-5">
                                            <div class="form-check form-check-inline">
                                                <input onchange="yesnoCheck(this);" class="form-check-input"
                                                    name="fittowork" type="radio" id="fittowork"
                                                    value="Yes"autocomplete="Yes" autofocus>

                                                <label style="color: white;" class="form-check-label"
                                                    for="Yes">{{ __('Yes') }}</label>
                                            </div>

                                            <div class="form-check form-check-inline style="margin-bottom: 15px;">
                                                <input onclick="document.getElementById('fitjob'.value = 'N/A')"
                                                    class="form-check-input"onchange="yesnoCheck(this);"
                                                    name="fittowork"type="radio" id="fittowork" value="No"
                                                    autocomplete="No" autofocus>
                                                <label style="color: white;"
                                                    class="form-check-label"for="No">{{ __('No') }}</label>
                                            </div>
                                            @csrf
                                        </div>

                                        <div style="margin-top: 15px">
                                            <label style="color: white;">Disabled</label>
                                        </div>

                                        <div class="col-5">
                                            <div class="form-check form-check-inline">
                                                <input onchange="yesnoCheck(this);" class="form-check-input"
                                                    name="regdep" type="radio" id="regdep"
                                                    value="Disabled" autocomplete="Disabled" autofocus>

                                                <label style="color: white;" class="form-check-label"
                                                    for="Yes">{{ __('Yes') }}</label>
                                            </div>

                                            <div class="form-check form-check-inline">
                                                <input onclick="document.getElementById('regdep'.value = 'N/A')"
                                                    class="form-check-input"onchange="yesnoCheck(this);"
                                                    name="regdep"type="radio" id="regdep" value="Not Disabled"
                                                    autocomplete="Not Disabled" autofocus>
                                                <label style="color: white;"
                                                    class="form-check-label"for="No">{{ __('No') }}</label>
                                            </div>

                                            @csrf
                                        </div>
                                        <p align="center"> <button type="submit" onclick="showDiv()"
                                                class="button button1 submit">
                                                <i class="loading-icon fa-lg fas fa-spinner fa-spin hide"></i> &nbsp;
                                                <i class="czi-user mr-2 ml-n1"></i>
                                                <span class="btn-txt">{{ __('Submit') }}</span></button>

                                        <div id="welcomeDiv" style="display:none;" class="answer_list"> Kindly do not
                                            refresh the page and not click on any button</div>
                                </section>
                                </p>
                            </div>
                    </div>

                </div>
            </div>

            </form>
            <script src="/js/jquery-3.3.1.min.js"></script>
            <script src="/js/jquery.steps.js"></script>
            <script src="/js/main.js"></script>
            <script>
                $(document).ready(function() {
                    $("#form-register").submit(function() {
                        $(".result").text("");
                        $(".loading-icon").removeClass("hide");
                        $(".submit").attr("disabled", true);
                        $(".btn-txt").text("Processing ... ");
                    });
                });

                function showDiv() {
                    document.getElementById('welcomeDiv').style.display = "block";

                }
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

 <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>

@csrf
