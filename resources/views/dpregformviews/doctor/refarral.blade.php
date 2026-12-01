<!DOCTYPE html>
<html>

<head>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

    <meta charset="utf-8">
    <title>Referral Form</title>
    <!-- Mobile Specific Metas -->
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
	{{-- bootstrap --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" >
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
                        @if ($docformCheck == 1)
                            <form class="form-register" id="form-register" action="{{ route('medicalreport.refarralstorecopy') }}" method="post" enctype="multipart/form-data" >
                        @else
                            <form class="form-register" id="form-register" action="{{ route('medicalreport.refarralstore') }}" method="post" enctype="multipart/form-data" >
                        @endif
                    
                            

                            <div id="form-total">
                                <!-- SECTION 1 -->
                                <h2 >
                                    <span class="step-text">Referral Case Information</span>
                                </h2>
                                <section>
                                    {{-- Personal information --}}
                                    <div class="inner">
                                        @if ($errors->any())
                                            <h4>{{ $errors->first() }}</h4>
                                        @endif
                                        @foreach ($pwdpinfo as $pwdpinfo)
                                            <input type="hidden" id="pwdpinfos_id" name="pwdpinfos_id"
                                                value="{{ $pwdpinfo->id }}">
                                        @endforeach
                                        @foreach ($docprofiles as $docprofile)
                                            <input type="hidden" name="docprofile_id" value="{{ $docprofile->id }}">
                                        @endforeach
                                        @foreach ($adate as $adate)
                                            <input type="hidden" name="boardnum" value="{{ $adate->adate }}">
                                            <input type="hidden" name="boarddate" value="{{ $adate->ddate }}">
                                            <input type="hidden" name="board_id" value="{{ $adate->aboard }}">
                                        @endforeach
                                        <div class="form-row">
                                            <div class="form-holder">
                                                <label for="docfname" class="required">Doctor First Name:</label>
                                                <input type="text" placeholder="Please enter your firstname"
                                                    class="form-control" id="docfname" name="docfname"
                                                    autocomplete="off" required>
                                            </div>
                                            <div class="form-holder">
                                                <label for="doclname" class="required">Doctor Last Name:</label>
                                                <input type="text" placeholder="Please enter your lastname"
                                                    class="form-control" id="doclname" name="doclname"
                                                    autocomplete="off" required>
                                            </div>
                                        </div>

                                        <div class="form-row form-row-date">
                                            <div class="form-holder form-holder-2">
                                                <label for="pmdc" class="required">PMDC no:</label>
                                                <input type="text" name="pmdc"  autocomplete="off" required>
                                            </div>
                                        </div>

                                        <div class="form-row">
                                            <div class="form-holder form-holder-2">
                                                <label for="docdate" class="required">Date:</label>
                                                <input type="date" placeholder="select date" class="form-control"
                                                    id="docdate" name="docdate" autocomplete="off" required>
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-holder form-holder-2">
                                                <label for="typeofd" class="required">Select Type of Disability</label>
                                                <select class="form-control" id="typeofd" name="typeofd" required style="padding: 1px;">
                                                    <option value="">Select main Disability</option>
                                                    @foreach (App\Models\Type::all() as $key => $value)
                                                        <option value="{{ $value->id }}" required>{{ $value->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-holder form-holder-2">
                                                <label for="causeofd">Select Cause of
                                                    Disability</label>
                                                <select class="form-control" id="causeofd" name="causeofd" style="padding: 1px;">
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-holder form-holder-2">
                                                <label for="natureofd">Select Nature of Disability
                                                </label>
                                                <select class="form-control" id="natureofd" name="natureofd" style="padding: 1px;">
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-holder form-holder-2">
                                                <label for="prothisis">Select Prosthesis </label>
                                                <select class="form-control" id="prosthisis" name="prosthisis" style="padding: 1px;">
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-row">
                                            <div class="form-holder form-holder-2">
                                                <label for="mequip" >Select Protective/Supportive
                                                    Equipment</label>
                                                <select class="form-control" id="mequip" name="mequip" style="padding: 1px;">
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-row form-row-date">
                                            <div class="form-holder form-holder-2">
                                                <label for="mtreat" >Recommended Medical
                                                    Treatment:</label>
                                                <input type="text" placeholder="Please enter Recommended Treatment"
                                                    class="form-control" id="mtreat" name="mtreat"
                                                    autocomplete="off">
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-holder form-holder-2">
                                                <label for="mtreat" class="required">Remark:</label>
                                                <textarea name="remarks" id="remarks" class="form-control" rows="5" required></textarea>
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-holder form-holder-2">
                                                <label for="mtreat" class="required">Attachment:</label>
                                                <input type="file" name="attachment" id="attachment" class="form-control" required accept=".png,.jpg,.jpeg,.pdf" onchange="validateFile(event, 'attachment')">
                                            </div>
                                        </div>
                                        @csrf
                                </section>
                            </div>
                    </div>
                    <div>
                        </section>
                        <p align="center"> 
							<button type="submit" class="button button1">Submit Form</button>
                        </p>
                    </div>
                </div>

            </div>
        </div>

        </form>
		
		<script src="https://code.jquery.com/jquery-3.2.1.slim.min.js" ></script>
		<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js" ></script>
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js" ></script>

        <script src="/js/jquery-3.3.1.min.js"></script>
        <script src="/js/jquery.steps.js"></script>
        <script src="/js/main.js"></script>

        <script>
                function validateFile(event, fileId) {
                    const fileInput = document.getElementById(fileId);
                    const file = fileInput.files[0];


                    if (file) {
                        const fileType = file.type;
                        const validTypes = ['image/png', 'image/jpeg', 'image/jpg' , 'application/pdf'];
                        if (!validTypes.includes(fileType)) {
                            alert('Invalid file type. Only PDF , JPEG, JPG, and PNG are allowed.');
                            event.preventDefault();
                            fileInput.value = '';
                            return false;
                        }
                    }

                    return true;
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

 <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>
@csrf
