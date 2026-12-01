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
                        <form class="form-register" id="form-register" action="{{ route('medicalreport.storecopy') }}"
                            method="post" enctype="multipart/form-data">

                            <div id="form-total">

                                <!-- SECTION 1 -->
                                <h2>
                                    <span class="step-icon"><i class="zmdi zmdi-check"></i></span>
                                    <span class="step-text">Personal Information</span>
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
                                            <input type="hidden" name="district" value="{{ $adate->adistrict }}">
                                            <input type="hidden" name="province" value="{{ $adate->aprovince }}">
                                        @endforeach
                                        @if ($tevta == 'No')
                                            <input type="hidden" name="technicalm" value="Absent">
                                            <input type="hidden" name="technicalmverified" value="Yes">
                                        @endif
                                        @if ($labor == 'No')
                                            <input type="hidden" name="vocationalm" value="Absent">
                                            <input type="hidden" name="vocationalmverified" value="Yes">
                                        @endif
                                        @foreach ($some as $som)
                                            
                                      
                                        <div class="form-row">
                                            <div class="form-holder">
                                                <label for="docfname" class="required">Doctor First Name:</label>
                                                <input type="text" placeholder="Please enter your firstname"
                                                    class="form-control" id="docfname" name="docfname"
                                                    autocomplete="off" value="{{$som->docfname}}"  required>
                                            </div>
                                            <div class="form-holder">
                                                <label for="doclname" class="required">Doctor Last Name:</label>
                                                <input type="text" value="{{$som->doclname}}"  placeholder="Please enter your lastname"
                                                    class="form-control" id="doclname" name="doclname"
                                                    autocomplete="off" required>
                                            </div>
                                        </div>

                                        <div class="form-row form-row-date">
                                            <div class="form-holder form-holder-2">
                                                <label for="pmdc" class="required">PMDC no:</label>
                                                <input type="text" name="pmdc"  value="{{$som->pmdc}}" autocomplete="off" required>
                                            </div>
                                        </div>

                                        <div class="form-row">
                                            <div class="form-holder form-holder-2">
                                                <label for="docdate" class="required">Date:</label>
                                                <input type="date" placeholder="select date" class="form-control"
                                                    id="docdate" name="docdate" value="{{$som->docdate}}" autocomplete="off" required>
                                            </div>
                                        </div>
                                        <!-- <div class="form-row">
                                            <div class="form-holder form-holder-2">
                                                <label for="typeofd" class="required">Select Type of Disability</label>
                                                <select class="form-control" id="typeofd" name="typeofd" required>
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
                                                <label for="causeofd" class="required">Select Cause of
                                                    Disability</label>
                                                <select class="form-control" id="causeofd" name="causeofd">
                                                </select>
                                            </div>
                                        </div> -->
                                        <div class="form-row">

                                            <div class="form-holder form-holder-2">

                                                <label for="typeofd" class="required">Select Type of

                                                    Disability</label>

                                                <select style="padding:0px 5px;" class="form-control" id="typeofd"
                                                    name="typeofd" required>

                                                    <option value="">Select main Disability</option>

                                                    @foreach (App\Models\Type::all() as $key => $value)
                                                    <option value="{{ $value->id }}"  {{ ($som->typeofd == $value->id ? "selected":"") }}>{{ $value->name }}
                                                    </option>
                                                @endforeach


                                                </select>

                                            </div>

                                        </div>

                                        <div class="form-row">

                                            <div class="form-holder form-holder-2">

                                                <label for="causeofd" class="required">Select Cause of

                                                    Disability</label>

                                                <select style="padding:0px 5px;" onchange="yesnoCheck(this);"
                                                    class="form-control" id="causeofd" name="causeofd" required>

                                                </select>

                                                <div id="ifYes" style="display: none;" class="mt-2 mb-1">

                                                    <input type="text" placeholder="Please enter Suggest Cause"
                                                        class="form-control" id="suggestcause" name="suggestcause"
                                                        autocomplete="off">

                                                </div>

                                                <script>
                                                    function yesnoCheck(that) {

                                                        if (that.value == "229" || that.value == "230" || that.value == "231" || that.value == "232" || that.value ==
                                                            "233" || that.value == "234" || that.value == "235" || that.value == "236" || that.value == "237") {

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
                                                <label for="natureofd" class="required">Select Nature of Disability
                                                </label>
                                                <select style="padding:0px 5px;" class="form-control" id="natureofd"
                                                    name="natureofd">
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-holder form-holder-2">
                                                <label for="prothisis" class="required">Select Prosthesis </label>
                                                <select class="form-control" style="padding:0px 5px;" id="prosthisis"
                                                    name="prosthisis">
                                                </select>
                                            </div>
                                        </div>

                                        <div class="form-row">
                                            <div class="form-holder form-holder-2">
                                                <label for="mequip" class="required">Select Protective/Supportive
                                                    Equipment</label>
                                                <select class="form-control" style="padding:0px 5px;" id="mequip"
                                                    name="mequip">
                                                </select>
                                            </div>
                                        </div>
                                        {{-- <div class="form-row">
											<div class="form-holder form-holder-2">
											<label for="mequip" class="required">Select Medical Treatment</label>
											<select class="form-control" style="padding:0px 5px;" id="mequip" name="mequip">
											</select>
											</div>
										</div> --}}
                                        <div class="form-row form-row-date">
                                            <div class="form-holder form-holder-2">
                                                <label for="mtreat" class="required">Recommended Medical
                                                    Treatment:</label>
                                                <input type="text" placeholder="Please enter Recommended Treatment"
                                                    class="form-control" id="mtreat" name="mtreat"
                                                    autocomplete="off">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label for="regdep" style="color:white;" class="required">Select Any Option</label><br>
                                            <label style="color:white;"><input type="radio"  name="regdep" value="Not Disabled" onclick="selectedRadio()" {{($som->regdep =="Not Disabled")? "checked" : "" }}  autocomplete="off" id="regdep" required > Not Disabled</label>
                                            <label style="color:white;"> <input type="radio"  name="regdep" value="Disabled" onclick="selectedRadio()" {{($som->regdep =="Disabled")? "checked" : "" }}  autocomplete="off" id="regdep" style="color:white;" > Disabled</label><br>
                                     
                                        </div>
                                        {{-- uuh --}}
                                        <div class="form-row form-row-date notdisrmk" id="notdisrmk">
                                            <div class="form-holder form-holder-2">
                                                <label for="mtreat" class="required">Not-Disabled Remarks:</label>
                                                <textarea name="notDisRemarks" id="notDisRemarks" class="form-control" rows="4"></textarea>
                                            </div>
                                        </div>
                                        <style>
                                            #notdisrmk, .notdisrmk{
                                                display: none;
                                            }
                                        </style>
                                  <div >
                                        <div>

                                            <label class="required" style="color:white;">Fit to Work </label>

                                        </div>

                                        <div class="col-5">

                                            <div class="form-check form-check-inline">

                                                <input onchange="yesnoCheck(this);" class="form-check-input"
                                                    name="fittowork" type="radio" id="fittowork"
                                                    value="Yes"autocomplete="Yes" {{ ($som->fittowork=="Yes")? "checked" : "" }} autofocus required>

                                                <label class="form-check-label" for="Yes"
                                                    style="color:white;">{{ __('Yes') }}</label>

                                            </div>

                                            <div class="form-check form-check-inline">

                                                <input onclick="document.getElementById('fitjob'.value = 'N/A')"
                                                    class="form-check-input"onchange="yesnoCheck(this);"
                                                    name="fittowork"type="radio" id="fittowork" {{ ($som->fittowork=="No")? "checked" : "" }} value="No"
                                                    autocomplete="No" autofocus>

                                                <label class="form-check-label"for="No"
                                                    style="color:white;">{{ __('No') }}</label>



                                            </div>

                                            @error('fittowork')
                                                <span class="invalid-feedback" role="alert">

                                                    <strong>{{ $message }}</strong>

                                                </span>
                                            @enderror

                                        </div>
                                        <div>
                                            <label for="regdep" style="color:white;" class="form-row">Registration No:</label>                 
                                           
                                       
                
                                                <div class="form-row">
                                                    
                                                        <div class="col-18">
                                                    <div class="col-3">
                                                        <input required type="text" value= "{{$regdt}}" id="dabtab" name="dabtab" readonly>
                                                    </div>
                                                    <div class="col-3">
                                                        <input required type="text" value="{{$regds}}"  id="distteh" name="distteh" readonly>
                                                    </div>
                                                    <div class="col-3">
                                                        <input required type="text" value="{{$regbs}}" id="board" name="board" readonly>
                                                    </div>
                                                    <div class="col-3">
                                                        <input required type="text" value="{{$regn}}"  id="regn" name="regn"readonly >
                                                    </div>
                                                </div>
                                        </div>
                                        </div>

                                        <div class="form-row form-row-date">
                                            <div class="form-holder form-holder-2">
                                                <label for="reremarks" class="required">Reassessment Remarks:</label>
                                                <input type="text" placeholder="Please enter Reassessment Remarks"
                                                    class="form-control" id="reremarks" name="reremarks"
                                                    autocomplete="off" required>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <input type="radio" name="radiobutton" value="1" checked
                                                autocomplete="off"  style="color:white;"> <label
                                                style="color:white;">Accept</label><br>
                                            <input type="radio" name="radiobutton" value="0"
                                                autocomplete="off" > <label style="color:white;">Reject</label>

                                        </div>
                                        @csrf
                                    </div>

                                </section>
                                <!-- SECTION 4 -->
                                <h2>
                                    <span class="step-icon"><i class="zmdi zmdi-check"></i></span>
                                    <span class="step-text">Files</span>
                                </h2>
                                <section>

                                    <body style="background: #fff;">
                                        <div class="container">
                                            <div class="row">
                                                <h4 style="color: #fff;" class="required">Choose Report in JPEG/PNG
                                                </h4>
                                                <input type="file" name="reportimage" id="reportimage"
                                                    onchange="previewFile(this)" accept=".png,.jpg,.jpeg,.pdf" onchange="validateFile(event, 'reportimage')"/>
                                                <img id="previewImgcb" style="color: white;" alt="profile image"
                                                    style="max-width: 130px; margin-top: 20px;" />


                                                <h4 style="color: #fff;" class="required">Please Upload Medical Report
                                                </h4>

                                                <input type="file" id="reportfile" name="reportfile" accept=".png,.jpg,.jpeg,.pdf" onchange="validateFile(event, 'reportfile')">

                                                {{-- <h4 style="color: #fff;" class="required">Please Upload Medical Report</h4> --}}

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
                            <button type="submit" class="button button1">Submit Form</button>


                            <!-- 10-01-23 -->
                        <div style="border-top: 2px solid white;">



                        </div>



                        <div class="" style="width: 600px">

                            <label for="" class="ml-5 mr-5 mt-2" style="color: #fff;">If you face any problem
                                in Medical Report Disability (type, cause, nature) then you can refer your case to PAC
                                committee, wait till the process completion.</label>

                        </div>

                        <p align="center">

                            <button type="button" class="button button1" data-toggle="modal"
                                data-target="#exampleModalCenter">

                                Instruction

                            </button>

                            <button type="button" class="button button1" data-toggle="modal"
                                data-target="#remarkModel" data-whatever="Remark">

                                Referral Case

                            </button>

                            {{-- instruction for reference --}}

                        <div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog"
                            aria-labelledby="exampleModalCenterTitle" aria-hidden="true">

                            <div class="modal-dialog modal-dialog-centered" role="document">

                                <div class="modal-content">

                                    <div class="modal-header">

                                        <h5 class="modal-title" id="exampleModalLongTitle">Information required for
                                            Referral Case</h5>

                                        <button type="button" class="close" data-dismiss="modal"
                                            aria-label="Close">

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

                        <div class="modal fade" id="remarkModel" tabindex="-1" role="dialog"
                            aria-labelledby="remarkModel" aria-hidden="true">

                            <div class="modal-dialog" role="document">

                                <div class="modal-content">

                                    <div class="modal-header">

                                        <h5 class="modal-title" id="">Referral Case</h5>

                                        <button type="button" class="close" data-dismiss="modal"
                                            aria-label="Close">

                                            <span aria-hidden="true">&times;</span>

                                        </button>

                                    </div>

                                    <div class="modal-body">

                                        <div class="form-group">

                                            <label for="recipient-name" class="col-form-label">Remark:</label>

                                            <textarea name="remarks" id="remarks" class="form-control" rows="5"></textarea>

                                        </div>

                                        <div class="form-group">

                                            <label for="message-text" class="col-form-label">Attachment:</label>

                                            <input type="file" name="attachment" id="attachment"
                                                class="form-control" accept=".png,.jpg,.jpeg,.pdf" onchange="validateFile(event, 'attachment')">

                                        </div>

                                        <div class="modal-footer">

                                            <button type="button" class="btn btn-secondary"
                                                data-dismiss="modal">Close</button>

                                            <button type="submit" class="btn btn-success">Submit Referral

                                                Case</button>

                                        </div>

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
                @endforeach

            </div>

        </div>

        </form>
        <!-- 10-1 -->


        <!-- </form> -->

        <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>

        <script src="/js/jquery-3.3.1.min.js"></script>
        <script src="/js/jquery.steps.js"></script>
        <script src="/js/main.js"></script>
</body>

</html>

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

<script>
    // uuh
    function selectedRadio() {
                var radioButtonValue = document.querySelector('input[name="regdep"]:checked').value;
                if (radioButtonValue == "Not Disabled") {
                    $("#regn").hide();
                    $("#board").hide();
                    $("#distteh").hide();
                    $("#dabtab").hide();
                    var x = document.querySelector('input[name="regdep"]:checked').value;
                    if(x == 'Not Disabled'){
                        document.getElementById("notdisrmk").style.display = "block"; //uu
                        document.getElementById("notDisRemarks").style.display = "block"; //uu
                    }
                    else{
                        document.getElementById("notdisrmk").style.display = "none"; //uu
                        document.getElementById("notDisRemarks").style.display = "none"; //uu
                    }
                } else {
                    $("#regn").show();
                    $("#board").show();
                    $("#distteh").show();
                    $("#dabtab").show();
                    var x = document.querySelector('input[name="regdep"]:checked').value;
                        document.getElementById("notdisrmk").style.display = "none"; //uu
                        document.getElementById("notDisRemarks").style.display = "none"; //uu
                }
            };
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
                    //   $('#natureofd').html('<option value="">Select Nature of Disability</option>'); 
                    //   $.each(result.natures,function(key,value){
                    //   $("#natureofd").append('<option value="'+value.id+'">'+value.name+'</option>');
                    //   });
                    //   $('#prosthisis').html('<option value="">Select Prosthesis</option>'); 
                    //   $.each(result.natures,function(key,value){
                    //   $("#prosthisis").append('<option value="'+value.id+'">'+value.name+'</option>');
                    //   });
                    //   $('mequip').html('<option value="">Select Prosthesis</option>'); 
                    //   $.each(result.natures,function(key,value){
                    //   $("mequip").append('<option value="'+value.id+'">'+value.name+'</option>');
                    //   });
                    //   $('#natureofd').html('<option value="">Select Type first</option>'); 

                    //   $('#prosthisis').html('<option value="">Select Type First</option>'); 

                    //   $('#mequip').html('<option value="">Select Type First</option>'); 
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
                                                       
                                                       $('#typeofd').ready( function() {
                                                           var type_id = "{{$som->typeofd}}";
                                                           var c ="{{$som->causeofd}}";
                                                           console.log(c)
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
                                                                           value.name +  '</option>');
                                                                           }
                                                                           else {
                                                                               $("#causeofd").append('<option  value="' + value.id + '"   >' +
                                                                           value.name +  '</option>');
                                                                           }
                                                                   });
                                                               }
                                                           });
                                                       });
                                                       $('#typeofd').ready( function() {
                                                           var type_id = "{{$som->typeofd}}";
                                                           var nature ="{{$som->natureofd}}";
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
                                                                           $("#natureofd").append('<option selected="selected" value="' +value.id + '"   >' +
                                                                       value.name +  '</option>');
                                                                       }
                                                                       else {
                                                                           $("#natureofd").append('<option  value="' + value.id + '"   >' +
                                                                       value.name +  '</option>');
                                                                       }
                                                                   });
                                                               }
                                                           });
                                                       });

                                                       $('#typeofd').ready( function() {
                                                           var type_id = "{{$som->typeofd}}";
                                                           var prot = "{{$som->prosthisis}}";
                                                        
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
                                                                   $('#prosthisis').html(
                                                                       '<option value="Not Fill">Select </option>');
                                                                   $.each(result.prothesiss, function(key, value) {
                                                                       // $("#natureofd").append('<option value="' + value.id + '">' +
                                                                       //     value.name + '</option>');

                                                                       if (prot == value.id) {
                                                                           $("#prosthisis").append('<option selected="selected" value="' +value.id + '"   >' +
                                                                       value.name +  '</option>');
                                                                       }
                                                                       else {
                                                                           $("#prosthisis").append('<option  value="' + value.id + '"   >' +
                                                                       value.name +  '</option>');
                                                                       }
                                                                   
                                                                   });
                                                               }
                                                           });
                                                       });
                                                       $('#typeofd').ready( function() {
                                                           var type_id = "{{$som->typeofd}}";
                                                          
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
                                                                       $("#mtreat").append('<option selected = "selected" value="' + value.id + '">' +
                                                                           value.name + '</option>');
                                                                   });
                                                               }
                                                           });
                                                       });
                                                       $('#typeofd').ready(function() {
                                                           var type_id = "{{$som->typeofd}}";
                                                           var prot = "{{$som->mequip}}";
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
                                                                       if (prot == value.id) {
                                                                           $("#mequip").append('<option selected="selected" value="' +value.id + '"   >' +
                                                                       value.name +  '</option>');
                                                                       }
                                                                       else {
                                                                           $("#mequip").append('<option  value="' + value.id + '"   >' +
                                                                       value.name +  '</option>');
                                                                       } 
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
