<!DOCTYPE html>
<html>

<head>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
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


    <meta charset="utf-8">
    <title>Update Form</title>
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
    </style>
    <!-- <button> submit css -->
</head>

<body>

    <div class="page-content">
        <div class="wizard-v5-content">
            <div class="wizard-form">
                <div class="">
                    <div class="">
                        <form class="form-register" id="form-register" action="/saveuserMB" method="post" enctype="multipart/form-data">
                            @foreach ($doc as $data)
                            <div id="form-total">
                                <!-- SECTION 1 -->
                                <section>

                                    <h2 style="background-color: #ffffff; padding:20px; border-radius:10px;">
                                        <span class="step-text">Update Medical Reports</span>
                                    </h2>
                                    <div class="inner pl-5 pr-5">
                                        <input type="hidden" name="updatestatus" value="updated">
                                        <input type="hidden" name="id" value="{{$id}}">
                                        <div class="form-holder form-holder-2 pt-2" id="notd">
                                            <label style="color:white;">Checked If PWD Not Disabled</label>
                                            &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" name="notdisabled" type="checkbox" id="notdisabled" value="Not Disabled" onchange="myFunction()" onclick="return confirm('یہ تبدیلی مستقل ہے۔ دوبارہ “Disable” ثابت کرنے کے لیے “Re-Assessment” ہو گی۔')">
                                                <input class="form-check-input" name="notdisabled" type="checkbox" id="notdisabled2" value="Not Disabled" onchange="myFunction2()" style="display:none">
                                            </div>
                                        </div>
                                        <div class="form-holder form-holder-2 pt-2" id="notd2" style="display:none">
                                            <label style="color:white;">Checked Back If PWD Is Disabled</label>
                                            &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" name="notdisabled" type="checkbox" id="notdisabled2" value="Not Disabled" onchange="myFunction2()">
                                            </div>
                                        </div>
                                        <script>
                                            function myFunction() {
                                                var x = document.getElementById("notdisabled").value;
                                                console.log(x = true);
                                                if (x = true) {
                                                    document.getElementById("notdis").style.display = "block";
                                                    document.getElementById("dis").style.display = "none";
                                                    document.getElementById("notd").style.display = "none";
                                                    document.getElementById("notd2").style.display = "block";

                                                    document.getElementById("notDisRemarks").style.display = "block"; //uu
                                                }
                                            }

                                            function myFunction2() {
                                                var x = document.getElementById("notdisabled2").value;
                                                console.log(x = true);
                                                if (x = true) {
                                                    document.getElementById("notdis").style.display = "none";
                                                    document.getElementById("dis").style.display = "block";
                                                    document.getElementById("notd2").style.display = "none";
                                                    document.getElementById("notd").style.display = "block";
                                                    document.getElementById("notDisRemarks").style.display = "none"; //uu

                                                }
                                            }
                                        </script>
                                        <p id="demo"></p>
                                        <hr style="color:white; background:white;">
                                        <div class="dis" id="dis">
                                            <div class="form-row">
                                                <div class="form-holder form-holder-2">
                                                    <label for="typeofd" class="required">Select Type of Disability</label>

                                                    <select class="form-control" id="typeofd" name="typeofd" style="padding: 0px 5px;" required>
                                                        <option value="">Select Type of Disability</option>
                                                        @foreach (App\Models\Type::all() as $key => $value)
                                                        <option value="{{ $value->id }}" {{ ($data->typeofd == $value->id ? "selected":"") }}>{{ $value->name }}</option>
                                                        @endforeach
                                                    </select>

                                                </div>
                                            </div>
                                            <div class="form-row">
                                                <div class="form-holder form-holder-2">
                                                    <label for="causeofd" class="required">Select Cause of
                                                        Disability</label>

                                                    <select class="form-control" style="padding:0px 5px;" id="causeofd" name="causeofd">
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-row">
                                                <div class="form-holder form-holder-2">
                                                    <label for="natureofd" class="required">Select Nature of Disability
                                                    </label>
                                                    <select style="padding:0px 5px;" class="form-control" id="natureofd" name="natureofd">
                                                    </select>
                                                </div>
                                            </div>
                                            @if ($data->reportimage == NULL)
                                            <div class="form-row">
                                                <div class="form-holder form-holder-2">
                                                    <label for="natureofd" class="required">Select Image for Medical Report
                                                    </label>
                                                    <input style="" class="form-control" type="file" name="reportimage" id="reportimage" accept=".png,.jpeg,.jpg" onchange="validateImage(event , 'reportimage')">
                                                </div>
                                                <label for="" class="text-light pl-4">
                                                    <strong>Note:</strong>
                                                    Upload Report as png, jpeg or jpg
                                                </label>
                                            </div>
                                            @else
                                            <div class="col-md-12">
                                                <div class="row">
                                                    {{-- <div class="col-md-6">
                                                            <div class="text-center">
                                                                <a href="{{asset('/uploadreports/'.$data->reportimage)}}" target="_blank">
                                                    <img src="{{asset('/uploadreports/'.$data->reportimage)}}" alt="Report Img Not Found {{$data->reportimage}}" style="max-width:130px;" />
                                                    </a>
                                                </div>
                                            </div> --}}
                                            <div class="col-md-6" style="margin-top: 50px;font-size:18px; font-weight: 700;">
                                                <div class="text-center">
                                                    <a href="{{asset('/uploadreports/'.$data->reportimage)}}" target="blank" alt=" Image not Attached {{$data->reportimage}}" style="max-width:100px; color: white; ">
                                                        Click Here to View Old medical report Image
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-row">
                                                    <div class="form-holder form-holder-2">
                                                        <label for="natureofd">Select Image to Update Medical Report
                                                        </label>
                                                        <input style="" class="form-control" type="file" name="reportimage" id="reportimage" accept=".png,.jpeg,.jpg" onchange="validateImage(event , 'reportimage')">
                                                    </div>
                                                    <label for="" class="text-light pl-4">
                                                        <strong>Note:</strong>
                                                        Upload Medical Report Image as png, jpeg or jpg
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                    @if ($data->reportfile == NULL)

                                    <div class="form-row">
                                        <div class="form-holder form-holder-2">
                                            <label for="natureofd" class="required">Select PDF for Medical Report
                                            </label>
                                            <input style="" class="form-control" type="file" name="reportfile" id="reportfile" accept=".pdf" onchange="validatePdf(event , 'reportfile')">
                                        </div>
                                        <label for="" class="text-light pl-4">
                                            <strong>Note:</strong>
                                            Upload Report as PDF
                                        </label>
                                    </div>

                                    @else
                                    <div class="col-md-12">
                                        <div class="row">
                                            <div class="col-md-6" style="margin-top: 50px;font-size:18px; font-weight: 700;">
                                                <div class="text-center">
                                                    <a href="{{asset('/uploadreports/'.$data->reportfile)}}" target="blank" alt=" File not Attached {{$data->reportfile}}" style="max-width:100px; color: white; ">
                                                        CLick Here to View Old medical report File
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-row">
                                                    <div class="form-holder form-holder-2">
                                                        <label for="natureofd">Select File for Update Report
                                                        </label>
                                                        <input style="" class="form-control" type="file" name="reportfile" id="reportfile" accept=".pdf" onchange="validatePdf(event,'reportfile')">
                                                    </div>
                                                    <label for="" class="text-light pl-4">
                                                        <strong>Note:</strong>
                                                        Upload Medical Report file as PDF
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                    <div class="form-holder form-holder-2">
                                        <label class="required" style="color:white;">Fit to Work </label>
                                        <br>
                                        @foreach ($assessmentreports as $pwdpinfo)

                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" name="fittowork" type="radio" id="fittowork" value="Yes" {{ $pwdpinfo->fittowork == 'Yes' ? 'checked' : '' }} autocomplete="Yes" autofocus>
                                            <label class="form-check-label" for="Yes" style="color:white;">{{ __('Yes') }}</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" name="fittowork" type="radio" id="fittowork" value="No" {{ $pwdpinfo->fittowork == 'No' ? 'checked' : '' }} autocomplete="No" autofocus>
                                            <label class="form-check-label" for="No" style="color:white;">{{ __('No') }}</label>
                                        </div>
                                        @endforeach
                                    </div>
                            </div>
                            <div class="notdis" id="notdis" style="display: none;">
                                <div class="form-row">
                                    <div class="form-holder form-holder-2">
                                        <label for="typeofd" class="required">
                                            <del>
                                                Select Type of Disability
                                            </del>
                                        </label>

                                        <select class="form-control" id="" name="typeofd" style="padding: 0px 5px;">
                                            <option value="" disabled></option>
                                        </select>

                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-holder form-holder-2">
                                        <label for="causeofd" class="required">
                                            <del>
                                                Select Cause of Disability
                                            </del>
                                        </label>

                                        <select class="form-control" style="padding:0px 5px;" id="" name="causeofd">
                                            <option value="" disabled></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-holder form-holder-2">
                                        <label for="natureofd" class="required">
                                            <del>Select Nature of Disability</del>
                                        </label>
                                        <select style="padding:0px 5px;" class="form-control" id="" name="natureofd">
                                            <option value="" disabled></option>
                                        </select>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-holder form-holder-2">
                                        <label for="" class="required">
                                            <del>
                                                Select Image for Medical Report
                                            </del>
                                        </label>
                                        <del>
                                            <input style="" class="form-control" type="file" name="reportimage" id="reportimage2" disabled="true" accept=".png,.jpg,.jpeg" onchange="validateImage(event , 'reportimage2')">
                                        </del>
                                    </div>
                                </div>
                                <div class="form-row">
                                    <div class="form-holder form-holder-2">
                                        <label for="" class="required">
                                            <del>
                                                Select File for Medical Report
                                            </del>
                                        </label>
                                        <del>
                                            <input style="" class="form-control" type="file" name="reportfile" id="reportfile2" disabled="true" accept=".pdf" onchange="validatePdf(event , 'reportfile2')">
                                        </del>
                                    </div>
                                    {{-- <span style="padding:0px 10px; color: white; font-size:14px; "><strong>( Note:</strong> Image extension should be jpg,jpeg or png. )</span> --}}
                                </div>
                                <div class="form-row" id="notDisRemarks">
                                    <div class="form-holder form-holder-2">
                                        <label for="" class="required">
                                            Remarks For Not-Disabled
                                        </label>
                                        <textarea style="" class="form-control" name="notdisableRemark" id="notdisableRemark" rows="4"></textarea>
                                    </div>
                                </div>
                                <div class="form-holder form-holder-2">
                                    <label class="required" style="color:white;">Fit to Work </label>
                                    <br>
                                    @foreach ($assessmentreports as $pwdp)
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" name="fittow" type="radio" id="" value="Yes" {{ ($pwdp->fittowork=="Yes")? "checked" : "checked" }}>
                                        <label class="form-check-label" for="Yes" style="color:white;">{{ __('Yes') }}</label>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                    </div>
                    @csrf
                </div>
                </section>
            </div>
        </div>
        <hr>
        <div>
            </section>
            <p align="center">
                <button type="submit" class="button button1">Update Form</button>
            </p>
        </div>

    </div>

    </div>

    </div>
    @endforeach
    </form>

    <script>
        function validateImage(event , fileId) {
            const fileInputImage = document.getElementById(fileId);
            const file = fileInputImage.files[0];

            if (file) {
                const fileType = file.type;
                const validTypes = ['image/png', 'image/jpeg', 'image/jpg'];
                if (!validTypes.includes(fileType)) {
                    alert('Invalid file type. Only JPEG, JPG, and PNG are allowed.');
                    event.preventDefault();
                    fileInputImage.value = '';
                    return false;
                }
            }

            return true
        }
    </script>

    <script>
        function validatePdf(event , fileId) {
            const fileInputMedicalReport = document.getElementById(fileId);
            const MedicalReportfile = fileInputMedicalReport.files[0];

            if (MedicalReportfile) {
                const fileType = MedicalReportfile.type;
                const validTypes = ['application/pdf'];
                if (!validTypes.includes(fileType)) {
                    alert('Invalid file type. Only PDF are allowed.');
                    event.preventDefault();
                    fileInputMedicalReport.value = '';
                    return false;
                }
            }

            return true
        }
    </script>


    <script>
        // On Change
        $(document).ready(function() {
            $('#typeofd').on('change', function() {
                var type_id = this.value;
                console.log('type_id');
                $('#causeofd').html('');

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
        // Ready 
        $(document).ready(function() {

            $('#typeofd').ready(function() {
                var type_id = "{{$data->typeofd}}";
                var c = "{{$data->causeofd}}";
                $('#causeofd').html('');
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
                            '<option value="Not Fill">Select Cause of Disability</option>');
                        $.each(result.causes, function(key, value) {
                            if (c == value.id) {
                                $("#causeofd").append('<option selected="selected" value="' + value.id + '"   >' +
                                    value.name + '</option>');
                            } else {
                                $("#causeofd").append('<option  value="' + value.id + '"   >' +
                                    value.name + '</option>');
                            }
                        });
                    }
                });
            });
            $('#typeofd').ready(function() {
                var type_id = "{{$data->typeofd}}";
                var nature = "{{$data->natureofd}}";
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
                            '<option value="Not Fill">Select Nature of Disability</option>');
                        $.each(result.natures, function(key, value) {
                            // $("#natureofd").append('<option value="' + value.id + '">' +
                            //     value.name + '</option>');

                            if (nature == value.id) {
                                $("#natureofd").append('<option selected="selected" value="' + value.id + '"   >' +
                                    value.name + '</option>');
                            } else {
                                $("#natureofd").append('<option  value="' + value.id + '"   >' +
                                    value.name + '</option>');
                            }
                        });
                    }
                });
            });

            $('#typeofd').ready(function() {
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
            $('#typeofd').ready(function() {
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
            $('#typeofd').ready(function() {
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
    <!-- </form> -->

    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>

    <script src="/js/jquery-3.3.1.min.js"></script>
    <script src="/js/jquery.steps.js"></script>
    <script src="/js/main.js"></script>
</body>

</html>





{{-- <script>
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
});

$(document).ready(function() {

$('#typeofd').ready( function() {
var type_id = "{{$data->typeofd}}";
var c ="{{$data->causeofd}}";
$('#causeofd').html('');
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
'<option value="Not Fill">Select Cause of Disability</option>');
$.each(result.causes, function(key, value) {
if (c == value.id) {
$("#causeofd").append('<option selected="selected" value="' + value.id + '">' +
    value.name + '</option>');
}
else {
$("#causeofd").append('<option value="' + value.id +'">' +
    value.name + '</option>');
}
});
}
});
});
$('#typeofd').ready( function() {
var type_id = "{{$data->typeofd}}";
var nature ="{{$data->natureofd}}";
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
'<option value="Not Fill">Select Nature of Disability</option>');
$.each(result.natures, function(key, value) {
// $("#natureofd").append('<option value="' + value.id + '">' +
    // value.name + '</option>');
if (nature == value.id) {
$("#natureofd").append('<option selected="selected" value="'+value.id + '">' +
    value.name + '</option>');
}
else {
$("#natureofd").append('<option value="' + value.id + '">' +
    value.name + '</option>');
}
});
}
});
});
$('#typeofd').ready( function() {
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
$('#typeofd').ready( function() {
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
$('#mtreat').html('<option value="">Select Medical Treatment
<option>');
    $.each(result.mtreatments, function(key, value) {
    $("#mtreat").append('
<option value="' + value.id + '">' +
    value.name + '</option>');
});
}
});
});
$('#typeofd').ready(function() {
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
</script> --}}
@csrf