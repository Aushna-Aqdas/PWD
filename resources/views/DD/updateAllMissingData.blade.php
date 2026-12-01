@extends('frontside.layouts.app')
@section('content')

<head>
    {{-- form validation --}}
    <style>
        .required:after {
            content: " *";
            color: red;
        }

        label {
            display: block;
            margin: 1px;
            padding: 1px;
        }

        .field {
            margin: 1px;
            padding: 1px;
        }

        .btn.btn-success {
            background-color: #28a745;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .btn.btn-success:hover {
            background-color: #218838;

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

        .inner .form-row .form-holderMissing {
            width: 100%;
            padding: 0 13px;
            position: relative;
        }

        .inner .form-row .form-holderMissing span {
            position: absolute;
            top: 57%;
            right: 10%;
            font-size: 19.2px;
            color: #666;
        }

        .inner .form-row .form-holderMissing.form-holderMissing-2 {
            width: 100%;
            position: relative;
        }

        .inner .form-row .form-holderMissing.form-holderMissing-2 span {
            position: absolute;
            top: 57%;
            right: 5%;
            color: #333;
        }

        .inner .form-row .form-holderMissing.form-holderMissing-2 span.card {
            left: 5%;
            color: #666;
            width: 16px;
        }

        .inner .form-row .form-holderMissing label {
            color: #fff;
            padding-bottom: 10px;
            display: block;
        }

        .inner .form-row .form-holderMissing label.special-label {
            display: inline-block;
            float: left;
            margin-top: 10px;
            padding-right: 20px;
        }

        .inner .form-row .form-holderMissing input,
        .inner .form-row .form-holderMissing select {
            width: 100%;
            padding: 11.5px 20px;
            border: none;
            border-radius: 3px;
            -o-border-radius: 3px;
            -ms-border-radius: 3px;
            -moz-border-radius: 3px;
            -webkit-border-radius: 3px;
            appearance: unset;
            -moz-appearance: unset;
            -webkit-appearance: unset;
            -o-appearance: unset;
            -ms-appearance: unset;
            outline: none;
            -moz-outline: none;
            -webkit-outline: none;
            -o-outline: none;
            -ms-outline: none;
            font-family: "Nunito", sans-serif;
            font-size: 16px;
            color: #000;
            box-sizing: border-box;
            -moz-box-sizing: border-box;
            -webkit-box-sizing: border-box;
            -o-box-sizing: border-box;
            -ms-box-sizing: border-box;
        }

        .inner .form-row .form-holderMissing input#account_number {
            padding-left: 50px;
        }

        .inner .form-row.form-row-step-2 .form-holderMissing select {
            padding: 9px 20px;
        }

        .inner .form-row #radio {
            padding-left: 13px;
            color: #fff;
            margin-bottom: -1px;
        }

        .inner .form-row .form-holderMissing select {
            background: #fff url("../images/wizard_v5_icon.png") no-repeat scroll;
            background-position: right 16px center;
            z-index: 1;
            cursor: pointer;
            color: #666;
            position: relative;
            font-weight: 600;
        }

        .inner .form-row.form-row-date .form-holderMissing select {
            float: left;
            width: 16.7%;
            margin-right: 20px;
        }

        .inner .form-row .form-holderMissing select option {
            background: #fff;
            color: #666;
        }

        .inner .form-row .form-holderMissing.form-holderMissing-2 .select-btn {
            top: 27%;
            right: 6.5%;
        }

        .inner .form-row .form-holderMissing .ui-datepicker-trigger {
            background: transparent;
            border: none;
            color: #666;
            font-size: 19px;
            position: absolute;
            cursor: pointer;
            right: 10.5%;
            top: 27.5%;
            outline: none;
            -o-outline: none;
            -ms-outline: none;
            -moz-outline: none;
            -webkit-outline: none;
        }

        .inner .form-row .form-holderMissing input,
        .inner .form-row .form-holderMissing select {
            width: 100%;
            padding: 5px;
        }
    </style>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- end --}}
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

    <meta charset="utf-8">
    <title>Missing Data Form</title>
    <!-- Mobile Specific Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
    <!-- Font-->
    <link rel="stylesheet" type="text/css" href="/css/nunito-font.css">
    <link rel="stylesheet" type="text/css" href="/fonts/material-design-iconic-font/css/material-design-iconic-font.min.css">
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
</head>

<body>
    <div class="page-content" style="background: none;">
        <div class="wizard-v5-content">
            <div class="wizard-form" style="margin-left:170px;">
                <div class="container">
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
                        <div style="padding:5%; ">
                            <!-- SECTION 1 -->
                            <h1 class="mb-5" style="display:flex;justify-content:center; color:whitesmoke; padding:10px;border-radius:5px;">
                                <span class="">Update Missing Fields </span>
                            </h1>
                            <form action="/dd/updateAllMissingData/saveAllMissingData/{{ $id }}" class="form-register" method="post" enctype="multipart/form-data">
                                @csrf
                                <input type="hidden" name="id" value="{{ $pwdpinfo->id }}" />
                                <input type="hidden" name="board" value="{{ $board }}" />
                                <section>
                                    <div class="inner">
                                        @if (is_null($pwdpinfos->firstname) || $pwdpinfos->firstname == '')
                                        <div class="form-row">
                                            <div class="form-holderMissing">
                                                <label for="firstname" class="required">First Name: (پہلا نام
                                                    )</label>
                                                <input type="text" pattern="[a-zA-Z\s]+" required placeholder="Please enter your firstname" class="form-control" id="firstname" name="firstname" autocomplete="off" value="{{ old('firstname') ?? $pwdpinfos->firstname }}">
                                                <small id="firstname-error" style="color: red;"></small>
                                                <script>
                                                    document.getElementById('firstname').addEventListener('input', function() {
                                                        var usernameInput = this.value;
                                                        var pattern = /^[a-zA-Z\s]+$/;
                                                        if (!pattern.test(usernameInput)) {
                                                            document.getElementById('firstname-error').textContent =
                                                                'First Name must contain only alphabetic characters and spaces.';
                                                            this.setCustomValidity('Invalid input');
                                                        } else {
                                                            document.getElementById('firstname-error').textContent = '';
                                                            this.setCustomValidity('');
                                                        }
                                                    });
                                                </script>
                                            </div>
                                        </div>
                                        @endif



                                        <div class="form-row">
                                            @if (is_null($pwdpinfos->cnic) || $pwdpinfos->cnic == '')
                                            <div class="form-holderMissing form-holderMissing-2">
                                                <label for="cnic" class="required">CNIC/CRMS: (قومی
                                                    شناختی کارڈ
                                                    نمبر)</label>
                                                @if (is_null($pwdpinfos->cnic))
                                                <input type="text" placeholder="Please enter without space/dash XXXXXXXXXXXXX" value="{{ $pwdpinfos->crms }}" name="cnic" id="cnic" required="" autocomplete="off" value="{{ old('crms') ?? $pwdpinfos->crms }}">
                                                @else
                                                <input type="text" placeholder="Please enter without space/dash XXXXXXXXXXXXX" maxlength="13" pattern="[0-9]{13}" data-inputmask="'mask': '9999999999999'" value="{{ $pwdpinfos->cnic }}" name="cnic" id="cnic" required="" autocomplete="off" value="{{ old('cnic') ?? $pwdpinfos->cnic }}">
                                                @endif
                                            </div>
                                            @endif


                                            @if (is_null($pwdpinfos->qualification) || $pwdpinfos->qualification == '')
                                            <div class="form-holderMissing form-holderMissing-2 mt-2">
                                                <label for="qualification" class="required">Qualification:
                                                    (تعلیمی
                                                    قابلیت )</label>
                                                <select type="text" name="qualification" id="qualification" class="form-control" autocomplete="off" value="{{ old('qualification') ?? $pwdpinfos->qualification }}" required>
                                                    <option value="" disabled selected>Please Select any option
                                                    </option>
                                                    <option {{ $pwdpinfos->qualification == '18 years' ? 'selected' : '' }} value="18 years">18 years</option>
                                                    <option {{ $pwdpinfos->qualification == '16 years' ? 'selected' : '' }} value="16 years">16 years</option>
                                                    <option {{ $pwdpinfos->qualification == '14 years' ? 'selected' : '' }} value="14 years">14 years</option>
                                                    <option {{ $pwdpinfos->qualification == '12 years' ? 'selected' : '' }} value="12 years">12 years</option>
                                                    <option {{ $pwdpinfos->qualification == '10 years' ? 'selected' : '' }} value="10 years">10 years</option>
                                                    <option {{ $pwdpinfos->qualification == '8 years' ? 'selected' : '' }} value="8 years">8 years</option>
                                                    <option {{ $pwdpinfos->qualification == '5 years' ? 'selected' : '' }} value="5 years">5 years</option>
                                                    <option {{ $pwdpinfos->qualification == '4 years' ? 'selected' : '' }} value="4 years">4 years</option>
                                                    <option {{ $pwdpinfos->qualification == '3 years' ? 'selected' : '' }} value="3 years">3 years</option>
                                                    <option {{ $pwdpinfos->qualification == '2 years' ? 'selected' : '' }} value="2 years">2 years</option>
                                                    <option {{ $pwdpinfos->qualification == '1 years' ? 'selected' : '' }} value="1 years">1 years</option>
                                                    <option {{ $pwdpinfos->qualification == 'Prep' ? 'selected' : '' }} value="Prep">
                                                        Prep</option>
                                                    <option {{ $pwdpinfos->qualification == 'Nursery' ? 'selected' : '' }} value="Nursery">Nursery</option>
                                                    <option {{ $pwdpinfos->qualification == 'None' ? 'selected' : '' }} value="None">
                                                        None</option>
                                                </select>
                                            </div>
                                            @endif
                                        </div>

                                        @if (is_null($pwdpinfos->phone) || $pwdpinfos->phone == '')
                                        <div class="form-row">
                                            <div class="form-holderMissing form-holderMissing-3">
                                                <label for="phone" class="required">Phone Number:
                                                    (موبائل نمبر)</label>
                                                <input type="text" maxlength="11" pattern="[0-9]{11}" placeholder="Start with '0' without space/dash (03xxxxxxxxx)" class="form-control" id="phone" required name="phone" autocomplete="off" value="{{ old('phone') ?? $pwdpinfos->phone }}">
                                                <small style="color: #fff">Enter your Cell Number with '0'
                                                    (03xx)
                                                    for Further
                                                    Correspondence </small>
                                            </div>
                                        </div>
                                        @endif


                                        <div class="form-row">
                                            @if ($assessmentReports == NULL)
                                            <div class="form-holderMissing form-holderMissing-2">
                                                <label for="fittowork" class="required">Fit to work: </label>
                                                <select type="text" name="fittowork" id="fittowork" class="form-control" autocomplete="off" required>
                                                    <option value="">Select option</option>
                                                    <option value="Yes">
                                                        Yes
                                                    </option>
                                                    <option value="No">
                                                        No
                                                    </option>
                                                </select>
                                            </div>
                                            @else
                                            @if(($assessmentReports->fittowork == NULL) || $assessmentReports->fittowork == '')
                                            <div class="form-holderMissing form-holderMissing-2">
                                                <label for="fittowork" class="required">Fit to work: </label>
                                                <select type="text" name="fittowork" id="fittowork" class="form-control" autocomplete="off" required>
                                                    <option value="">Select option</option>
                                                    <option value="Yes" {{ $assessmentReports->fittowork == 'Yes' ? 'selected' : '' }}>
                                                        Yes
                                                    </option>
                                                    <option value="No" {{ $assessmentReports->fittowork == 'No' ? 'selected' : '' }}>
                                                        No
                                                    </option>
                                                </select>
                                            </div>
                                            @endif
                                            @endif

                                        </div>


                                        <div class="form-row">
                                            @if (is_null($docforms->natureofd) ||
                                            $docforms->natureofd == '' ||
                                            is_null($docforms->causeofd) ||
                                            $docforms->causeofd == '' ||
                                            is_null($docforms->typeofd) ||
                                            $docforms->typeofd == '')
                                            <div class="form-holderMissing form-holderMissing-2">
                                                <label for="typeofd" class="required">Type of Disability:
                                                    (معزوری کی
                                                    اقسام)</label>
                                                <select class="form-control" id="typeofd" name="typeofd" required>
                                                    <option value="">Select Type of Disability
                                                    </option>
                                                    @foreach (App\Models\Type::all() as $value)
                                                    <option value="{{ $value->id }}">
                                                        {{ $value->name }}
                                                    </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="form-holderMissing form-holderMissing-2">
                                                <label for="causeofd" class="required">Cause of
                                                    Disability: (معزوری کی وجہ)
                                                </label>
                                                <select class="form-control" id="causeofd" name="causeofd" required>

                                                </select>
                                            </div>
                                            <div class="form-holderMissing form-holderMissing-2">
                                                <label for="natureofd" class="required">Nature of
                                                    Disability:</label>
                                                <select class="form-control" id="natureofd" name="natureofd" required>

                                                </select>
                                            </div>
                                            @endif
                                            <div class="form-holderMissing form-holderMissing-2 mt-4">

                                                <div class="row">
                                                    <label for="natureofd" class="required">Registration PCRDP:</label>

                                                    <div class="col-2">
                                                        <select class="form-control" id="regdt" required name="regdt">
                                                            <option value="">Select</option>
                                                            @foreach (App\Models\Regdt::all() as $key => $value)
                                                            <option value="{{ $value->name }}">{{ $value->name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>

                                                    <div class="col-2">

                                                        <select class="form-control" id="regd" name="regd" required>
                                                        </select>
                                                    </div>
                                                    <div class="col-2">
                                                        <select class="form-control" id="regb" name="regb" required>
                                                        </select>
                                                    </div>
                                                    <p style="color: white;">-PB-</p>
                                                    <div class="col-2"> <input type="text" placeholder="Reg num" class="form-control" required id="regn" name="regn"> </div>
                                                </div>
                                            </div>
                                            <p style="font-size: 12px; color: white;">Please Enter PWD`s Registration
                                                Number</p>

                                            <div class="form-holderMissing form-holderMissing-2">
                                                <label for="natureofd" class="required">Attach Disability
                                                    Certificate:</label>
                                                <input type="file" class="form-control" required name="reportfile2" id="reportfile2" accept=".pdf" onchange="validateFile(event, 'reportfile2')">
                                                <p style="font-size: 12px; color: white;"><b>Note: </b> File should be
                                                    in PDF (.pdf) form</p>
                                            </div>

                                            <div class="form-holderMissing form-holderMissing-2">
                                                <div style="margin-left: auto; margin-right:auto;">
                                                    <button type="submit" style="border-radius: 10px; width: 120px;" class="btn btn-primary text-center">Submit</button>
                                                </div>
                                            </div>
                                        </div>

                                    </div>
                                </section>
                            </form>
                            <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha256-4+XzXVhsDmqanXGHaHvgh1gMQKX40OUvDEBTu8JcmNs=" crossorigin="anonymous"></script>
                            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.6.0/dist/umd/popper.min.js" integrity="sha384-KsvD1yqQ1/1+IA7gi3P0tyJcT3vR+NdBTt13hSJ2lnve8agRGXTTyNaBYmCR/Nwi" crossorigin="anonymous">
                            </script>
                            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0-beta2/dist/js/bootstrap.min.js" integrity="sha384-nsg8ua9HAw1y0W1btsyWgBklPnCUAFLuTMS2G72MMONqmOymq585AcH49TLBQObG" crossorigin="anonymous">
                            </script>

                            <script>
                                function validateFile(event, fileId) {
                                    const fileInput = document.getElementById(fileId);
                                    const file = fileInput.files[0];


                                    if (file) {
                                        const fileType = file.type;
                                        const validTypes = ['application/pdf'];
                                        if (!validTypes.includes(fileType)) {
                                            alert('Invalid file type. Only PDF is allowed.');
                                            event.preventDefault();
                                            fileInput.value = '';
                                            return false;
                                        }
                                    }

                                    return true;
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
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </div>
    </div>
</body>
@endsection
@section('script')
<script type="text/javascript" src="https://code.jquery.com/jquery-1.8.2.js"></script>
<script>
    $(document).ready(function() {
        $('#regdt').on('change', function() {
            var regdt_id = this.value;
            $("#regd").html('');
            $.ajax({
                url: "{{ url('Regd-b') }}",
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
                url: "{{ url('Regb') }}",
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
                        $("#causeofd").append('<option value="' + value.id +
                            '">' +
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
                        $("#natureofd").append('<option value="' + value.id +
                            '">' +
                            value.name + '</option>');
                    });
                }
            });
        });



    });
</script>
@endsection