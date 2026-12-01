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
    <title>Referral Case</title>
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

    <script src="https://code.jquery.com/jquery-1.10.2.js"></script>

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
                    <div class="">
                        @if ($message = Session::get('success'))
                            <div class="alert alert-success alert-block">
                                <button type="button" class="close" data-dismiss="alert">×</button>
                                <strong>{{ $message }}</strong>
                            </div>
                        @endif
                        @if (count($errors) > 0)
                            <div class="alert alert-danger">
                                
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        {{-- "{{ route('medicalreport.store') }}" --}}

                        <!-- <form class="form-register" id="form-register"  action="/checkreferralcase/{{$refer->id}}" method="post" enctype="multipart/form-data" >
                            @csrf
                            @method('PUT') -->
                            <form class="form-register" id="form-register" method="POST"   enctype="multipart/form-data" >
                            @csrf
                            <div id="form-total">
                                <!-- SECTION 1 -->
                                <h2 >
                                    <span class="step-icon"><i class="zmdi zmdi-check"></i></span>
                                    <span class="step-text">Personal Information</span>
                                </h2>
                                <div class="m-2 p-1" style="border-radius: 10px; background-color:rgb(173, 173, 159);">
                                    <h4>Suggested Cause:</h4>

                                    <span>{{$refer->suggestcause}}</span>

                                    <h4>Remarks:</h4>

                                    <span>{{$refer->remarks}}</span>

                                    <h4>Attachment:</h4>

                                    <img src="{{ URL::asset('referralcases/'.$refer->attachment) }}" class="img-fluid" alt="{{$refer->attachment}}">
                                </div>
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
                                                <label for="docfname" class="required">Doctor Full Name:</label>
                                                <input type="text" placeholder="Please enter your full name"
                                                   value="{{$pac->name}}" class="form-control" id="docfname" name="docfname"
                                                    autocomplete="off" readonly>
                                            </div>
                                            {{-- <div class="form-holder">
                                                <label for="doclname" class="required">Doctor Last Name:</label>
                                                <input type="text" placeholder="Please enter your lastname"
                                                value="{{$pac->name}}" class="form-control" id="doclname" name="doclname"
                                                    autocomplete="off" readonly>
                                            </div> --}}
                                        </div>

                                        <div class="form-row form-row-date">
                                            <div class="form-holder form-holder-2">
                                                <label for="pmdc" class="required">PMDC no:</label>
                                                <input value="{{$pac->pmdc}}" type="text" name="pmdc"  autocomplete="off" readonly>
                                            </div>
                                        </div>

                                        <div class="form-row">
                                            <div class="form-holder form-holder-2">
                                                <label for="docdate" class="required">Date:</label>
                                                <input type="date" placeholder="select date" class="form-control"
                                                    id="docdate" name="docdate" autocomplete="off" required>
                                            </div>
                                        </div>
                                        <input type="hidden" name="checkdisable" id="checkdisable">
                                            <div class="form-holder form-holder-2 pt-2" id="notd">
                                                <label style="color:white;">Checked If PWD Not Disabled</label>
                                                &nbsp;  &nbsp;  &nbsp;  &nbsp;  &nbsp;  &nbsp;
                                                <div class="form-check form-check-inline">
                                                    <input  class="form-check-input"
                                                        name="notdisabled" type="checkbox" id="notdisabled"
                                                        value="Not Disabled" onchange="myFunction()" onclick= "return confirm('یہ تبدیلی مستقل ہے۔ دوبارہ “Disable” ثابت کرنے کے لیے “Re-Assessment” ہو گی۔')">
                                                        <input  class="form-check-input"
                                                        name="notdisabled" type="checkbox" id="notdisabled2"
                                                        value="Not Disabled" onchange="myFunction2()" style="display:none">
                                                </div>
                                            </div>
                                            <div class="form-holder form-holder-2 pt-2" id="notd2" style="display:none">
                                                <label style="color:white;">Checked Back If PWD Is Disabled</label>
                                                &nbsp;  &nbsp;  &nbsp;  &nbsp;  &nbsp;  &nbsp;
                                                <div class="form-check form-check-inline">
                                                    <input  class="form-check-input"
                                                        name="notdisabled" type="checkbox" id="notdisabled2" value="Disabled" onchange="myFunction2()">
                                                </div>
                                            </div>
                                                <script>
                                                    function myFunction() {
                                                      var x = document.getElementById("notdisabled").value;
                                                      console.log(x = true);
                                                        if(x = true){
                                                            document.getElementById("checkdisable").value = "notdisabled";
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
                                                        if(x = true){
                                                            document.getElementById("checkdisable").value = "disabled";
                                                            document.getElementById("notdis").style.display  = "none";
                                                            document.getElementById("dis").style.display     = "block";
                                                            document.getElementById("notd2").style.display   = "none";
                                                            document.getElementById("notd").style.display    = "block";
                                                          document.getElementById("notDisRemarks").style.display = "none"; //uu
                                                        }
                                                    }
                                                </script>
                                        <div class="dis" id="dis">
                                            <div class="form-row">
                                                <div class="form-holder form-holder-2">
                                                    <label for="typeofd" class="required">Select Type of Disability</label>
                                                    <select style="padding: 2px 2px;" class="form-control" id="typeofd" name="typeofd" >
                                                        @foreach (App\Models\Type::all() as $key => $value)
                                                            @if($value->id == $refer->typeofd )
                                                                <option  value="{{ $value->id }}">{{ $value->name }}
                                                                </option>
                                                            @endif
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
    
                                            <div class="form-row">
    
                                                <div class="form-holder form-holder-2">
    
                                                    <label for="causeofd" class="required">Select Cause of
    
                                                        Disability</label>
    
                                                    <select style="padding: 2px 2px;" onchange="yesnoCheck(this);" class="form-control" id="causeofd" name="causeofd" required>
    
                                                        <option selected disabled>Select Cause of Disability</option>
    
                                                        @foreach ($causes as $key => $value)
    
                                                            <option  value="{{ $value->id }}">{{ $value->name }}
    
                                                            </option>
    
                                                        @endforeach
    
                                                    </select>
    
                                                    
    
                                                    <div id="ifYes" style="display: none;" class="mt-2 mb-1">
                                                        <!-- <form  method="GET" enctype="multipart/form-data">
                                                                @csrf -->
                                                                <label>Add New Cause of Disability</label>
                                                            <input type="hidden" id="lasttypeofd"
                                                                        name="lasttypeofd" value="{{ $refer->typeofd }}"
                                                                        readonly>
                                                            <input type="text" class="form-control"
                                                                id="suggestcause" name="suggestcause"
                                                                autocomplete="off">
                                                                <button formaction="/storecauserefer" 
                                                                    type="submit" class="btn">Press Add</button>
                                                                <label>If Not exist in the System Add First </label>
                                                            <!-- </form> -->
                                                    </div>
    
                                                    <script>
    
                                                        function yesnoCheck(that) {
    
                                                            if (that.value == "229" || that.value == "230" || that.value == "231" || that.value == "232" || that.value == "233" || that.value == "234" || that.value == "235" || that.value == "236" || that.value == "237") {
    
                                                                document.getElementById("ifYes").style.display = "block";
    
                                                            } else {
    
                                                                document.getElementById("ifYes").style.display = "none";
    
                                                            }
    
                                                        }
    
                                                    </script>
    
                                                </div>
    
                                            </div>
                                            <div class="form-row">
                                                <div class="form-holder form-holder-2">
                                                    <label for="natureofd" class="required">Select Nature of Disability
                                                    </label>
                                                    <select style="padding: 2px 2px;" class="form-control" id="natureofd" name="natureofd" required>
                                                        <option selected disabled>Select Nature of Disability</option>
                                                        @foreach ($natures as $key => $value)
                                                            <option  value="{{ $value->id }}">{{ $value->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-row">
                                                <div class="form-holder form-holder-2">
                                                    <label for="prothisis" class="required">Select Prosthesis </label>
                                                    <select style="padding: 2px 2px;" class="form-control" id="prosthisis" name="prosthisis" required>
                                                        <option selected disabled>Select Prosthesis of Disability</option>
                                                        @foreach ($prothesis as $key => $value)
                                                            <option  value="{{ $value->id }}">{{ $value->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
    
                                            <div class="form-row">
                                                <div class="form-holder form-holder-2">
                                                    <label for="mequip" class="required">Select Protective/Supportive
                                                        Equipment</label>
                                                    <select style="padding: 2px 2px;" class="form-control" id="mequip" name="mequip" required>
                                                        <option selected disabled>Select Supportive of Disability</option>
                                                        @foreach ($mequip as $key => $value)
                                                            <option  value="{{ $value->id }}">{{ $value->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-row form-row-date">
                                                <div class="form-holder form-holder-2">
                                                    <label for="mtreat" class="required">Recommended Medical
                                                        Treatment:</label>
                                                    <input type="text" placeholder="Please enter Recommended Treatment"
                                                        class="form-control" id="mtreat" name="mtreat"
                                                        autocomplete="off" value="{{$refer->mtreat}}">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="notdis" id="notdis" style="display: none;">
                                            <div class="form-row">
                                                <div class="form-holder form-holder-2">
                                                    <label for="typeofd" class="required">Select Type of Disability</label>
                                                        @foreach (App\Models\Type::all() as $key => $value)
                                                            @if ('10' == $value->id)
                                                                <input type="text" value="{{ $value->name }}" readonly>
                                                            @endif
                                                        @endforeach
                                                </div>
                                            </div>
                                            <div class="form-row">
                                                <div class="form-holder form-holder-2">
                                                    <label for="causeofd" class="required">Select Cause of Disability</label>
                                                    <select style="padding: 2px 2px;" class="form-control" id="causeofd" name="causeofd" required>
                                                        <option selected readonly>Not Disabled</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-row">
                                                <div class="form-holder form-holder-2">
                                                    <label for="natureofd" class="required">Select Nature of Disability
                                                    </label>
                                                    <select style="padding: 2px 2px;" class="form-control" id="natureofd" name="natureofd" required>
                                                        <option selected readonly>Not Disabled</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-row">
                                                <div class="form-holder form-holder-2">
                                                    <label for="prothisis" class="required">Select Prosthesis </label>
                                                    <select style="padding: 2px 2px;" class="form-control" id="prosthisis" name="prosthisis" required>
                                                        <option selected readonly>Not Disabled</option>
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="form-row">
                                                <div class="form-holder form-holder-2">
                                                    <label for="mequip" class="required">Select Protective/Supportive
                                                        Equipment</label>
                                                    <select style="padding: 2px 2px;" class="form-control" id="mequip" name="mequip" required>
                                                        <option selected readonly>Not Disabled</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="form-row form-row-date">
                                                <div class="form-holder form-holder-2">
                                                    <label for="mtreat" class="required">Recommended Medical
                                                        Treatment:</label>
                                                    <input type="text" placeholder="Please enter Recommended Treatment"
                                                        class="form-control" id="mtreat" name="mtreat"
                                                        autocomplete="off" value="Not Disabled" readonly>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="form-row form-row-date">
                                            <div class="form-holder form-holder-2">
                                                <label for="pacremarks" class="required">Remarks </label>
                                                <textarea name="pacremarks" id="pacremarks" class="form-control" rows="5">{{$refer->pacremarks}}</textarea>
                                            </div>
                                        </div>
                                        @csrf
                                    </div>
                                </section>
                                <!-- SECTION 4 -->
<!--                                
                            </div>
                    </div>
                    <div>
                        </section> -->
                        <p align="center"> 
							<button type="submit" formaction="{{route('checkreferralcase',$refer->id) }}"  class="button button1">Submit Form</button>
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

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'G-MEJMNHHFKH');
</script>

<script>
    // $(document).ready(function() {
    //     $('#typeofd').on('change', function() {
    //         var type_id = this.value;
    //         $("#causeofd").html('');
    //         $.ajax({

    //             url: "{{ url('get-sdisability-by-mdisability') }}",
    //             type: "post",
    //             data: {
    //                 type_id: type_id,
    //                 _token: '{{ csrf_token() }}'
    //             },
    //             dataType: 'json',
    //             success: function(result) {
    //                 $('#causeofd').html(
    //                     '<option value="">Select Cause of Disability</option>');
    //                 $.each(result.causes, function(key, value) {
    //                     $("#causeofd").append('<option value="' + value.id + '">' +
    //                         value.name + '</option>');
    //                 });
    //             }
    //         });
    //     });
    //     $('#typeofd').on('change', function() {
    //         var type_id = this.value;
    //         $("#natureofd").html('');
    //         $.ajax({
    //             url: "{{ url('get-type-by-disability') }}",
    //             type: "post",
    //             data: {
    //                 type_id: type_id,
    //                 _token: '{{ csrf_token() }}'
    //             },
    //             dataType: 'json',
    //             success: function(result) {
    //                 $('#natureofd').html(
    //                     '<option value="">Select Nature of Disability</option>');
    //                 $.each(result.natures, function(key, value) {
    //                     $("#natureofd").append('<option value="' + value.id + '">' +
    //                         value.name + '</option>');
    //                 });
    //             }
    //         });
    //     });

    //     $('#typeofd').on('change', function() {
    //         var type_id = this.value;
    //         $("#prosthisis").html('');
    //         $.ajax({
    //             url: "{{ url('get-causes-by-type') }}",
    //             type: "POST",
    //             data: {
    //                 type_id: type_id,
    //                 _token: '{{ csrf_token() }}'
    //             },
    //             dataType: 'json',
    //             success: function(result) {
    //                 $('#prosthisis').html('<option value="">Select Prosthesis</option>');
    //                 $.each(result.prothesiss, function(key, value) {
    //                     $("#prosthisis").append('<option value="' + value.id +
    //                         '">' + value.name + '</option>');
    //                 });
    //             }
    //         });
    //     });


    //     $('#typeofd').on('change', function() {
    //         var type_id = this.value;
    //         $("#mtreat").html('');
    //         $.ajax({
    //             url: "{{ url('get-natures-by-type') }}",
    //             type: "POST",
    //             data: {
    //                 type_id: type_id,
    //                 _token: '{{ csrf_token() }}'
    //             },
    //             dataType: 'json',
    //             success: function(result) {
    //                 $('#mtreat').html('<option value="">Select Medical Treatment</option>');
    //                 $.each(result.mtreatments, function(key, value) {
    //                     $("#mtreat").append('<option value="' + value.id + '">' +
    //                         value.name + '</option>');
    //                 });
    //             }
    //         });
    //     });
    //     $('#typeofd').on('change', function() {
    //         var type_id = this.value;
    //         $("#mequip").html('');
    //         $.ajax({
    //             url: "{{ url('get-equip-by-type') }}",
    //             type: "POST",
    //             data: {
    //                 type_id: type_id,
    //                 _token: '{{ csrf_token() }}'
    //             },
    //             dataType: 'json',
    //             success: function(result) {
    //                 $('#mequip').html(
    //                 '<option value="">Select Medical Equipments</option>');
    //                 $.each(result.mequipments, function(key, value) {
    //                     $("#mequip").append('<option value="' + value.id + '">' +
    //                         value.name + '</option>');
    //                 });
    //             }
    //         });
    //     });
    // });
</script>
@csrf
