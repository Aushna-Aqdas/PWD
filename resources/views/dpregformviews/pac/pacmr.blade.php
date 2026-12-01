<!DOCTYPE html>
<html>

<head>


    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

    <meta charset="utf-8">
    <title>Referral Case</title>
    <!-- Mobile Specific Metas -->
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

        p.one {
            border-style: solid;
            border-color: white;
            border-width: 100%;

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
                                <button type="button" class="close" data-dismiss="alert"></button>
                                <strong>{{ $message }}</strong>
                            </div>
                        @endif
                        @if (count($errors) > 0)
                            <div class="alert alert-danger">
                                <strong>Changes!</strong> Done.
                                <ul>
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif




                        @foreach ($pwdpinfos as $pwdpinfo)
                            <form class="form-register" id="form-register" method="POST" enctype="multipart/form-data">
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





                                            <input type="hidden" id="pwdpinfos_id" name="pwdpinfos_id"
                                                value="{{ $pwdpinfo->id }}">


                                            <input type="hidden" name="docprofile_id" value="{{ $pwdpinfo->id }}">
                                            <input type="hidden" name="boardnum" value="{{ $pwdpinfo->boardnum }}">
                                            <input type="hidden" name="board_id" value="{{ $pwdpinfo->board_id }}">
                                            <input type="hidden" name="boarddate" value="{{ $pwdpinfo->boarddate }}">










                                            <div class="form-row">
                                                <div class="form-holder">
                                                    <label for="docfname" class="required">Doctor First Name:</label>
                                                    <input readonly type="text"
                                                        placeholder="Please enter your firstname" class="form-control"
                                                        id="docfname" name="docfname" autocomplete="off"
                                                        value="{{ $pwdpinfo->docfname }}">
                                                </div>
                                                <div class="form-holder">
                                                    <label for="doclname" class="required">Doctor Last Name:</label>
                                                    <input readonly type="text"
                                                        placeholder="Please enter your lastname" class="form-control"
                                                        id="doclname" name="doclname" autocomplete="off"
                                                        value="{{ $pwdpinfo->doclname }}">
                                                </div>
                                            </div>

                                            <div class="form-row form-row-date">
                                                <div class="form-holder form-holder-2">
                                                    <label for="pmdc" class="required">PMDC no:</label>
                                                    <input readonly type="text" name="pmdc" required=""
                                                        autocomplete="off" value="{{ $pwdpinfo->pmdc }}">
                                                </div>
                                            </div>

                                            <div class="form-row">
                                                <div class="form-holder form-holder-2">
                                                    <label for="docdate" class="required">Date:</label>
                                                    <input readonly type="date" placeholder="select date"
                                                        class="form-control" id="docdate" name="docdate"
                                                        autocomplete="off" value="{{ $pwdpinfo->docdate }}">
                                                </div>
                                            </div>
                                            <input type="hidden" name="checkdisable" id="checkdisable">
                                            <div class="form-holder form-holder-2 pt-2" id="notd">
                                                <label style="color:white;">Checked If PWD Not Disabled</label>
                                                &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" name="notdisabled" type="checkbox"
                                                        id="notdisabled" value="Not Disabled" onchange="myFunction()"
                                                        onclick= "return confirm('یہ تبدیلی مستقل ہے۔ دوبارہ “Disable” ثابت کرنے کے لیے “Re-Assessment” ہو گی۔')">
                                                    <input class="form-check-input" name="notdisabled"
                                                        type="checkbox" id="notdisabled2" value="Not Disabled"
                                                        onchange="myFunction2()" style="display:none">
                                                </div>
                                            </div>
                                            <div class="form-holder form-holder-2 pt-2" id="notd2"
                                                style="display:none">
                                                <label style="color:white;">Checked Back If PWD Is Disabled</label>
                                                &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" name="notdisabled"
                                                        type="checkbox" id="notdisabled2" value="Disabled"
                                                        onchange="myFunction2()">
                                                </div>
                                            </div>
                                            <script>
                                                function myFunction() {
                                                    var x = document.getElementById("notdisabled").value;
                                                    console.log(x = true);
                                                    if (x = true) {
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
                                                    if (x = true) {
                                                        document.getElementById("checkdisable").value = "disabled";
                                                        document.getElementById("notdis").style.display = "none";
                                                        document.getElementById("dis").style.display = "block";
                                                        document.getElementById("notd2").style.display = "none";
                                                        document.getElementById("notd").style.display = "block";
                                                        document.getElementById("notDisRemarks").style.display = "none"; //uu
                                                    }
                                                }
                                            </script>
                                            <!---------------------------------->
                                            <div class="dis" id="dis">
                                                <label style="color:white ;">Previous Given Disability<br>
                                                    Nature/Type/Cause/Prosthisis/mequip</label>
                                                <br>
                                                <br>
                                                <div class="row">
                                                    <div class="form-row">
                                                        <div class="form-holder form-holder-2">
                                                            @foreach (App\Models\Type::all() as $key => $value)
                                                                @if ($pwdpinfo->typeofd == $value->id)
                                                                    <label>Type</label>
                                                                    <input type="text" value="{{ $value->name }}"
                                                                        readonly>
                                                                    <input type="hidden" id="lasttypeofd"
                                                                        name="lasttypeofd"
                                                                        value="{{ $pwdpinfo->typeofd }}" readonly>
                                                                @endif
                                                            @endforeach
                                                        </div>
                                                        <div class="form-holder form-holder-2">
                                                            @foreach (App\Models\Nature::all() as $key => $value)
                                                                @if ($pwdpinfo->natureofd == $value->id)
                                                                    <label>Nature</label>
                                                                    <input type="text" value="{{ $value->name }}"
                                                                        readonly>
                                                                    <input type="hidden" class="form-control"
                                                                        id="lastnatureofd" name="lastnatureofd"
                                                                        value="{{ $pwdpinfo->natureofd }}" readonly>
                                                                @endif
                                                            @endforeach
                                                        </div>

                                                    </div>

                                                    <input type="hidden" class="form-control" id="lasttypeofd"
                                                        name="lasttypeofd" value="{{ $pwdpinfo->typeofd }}" readonly>
                                                    <div class="form-row">
                                                        <div class="form-holder form-holder-2">
                                                            @if ($pwdpinfo->causeofd != '229' or '230' or '231' or '232' or '233' or '234' or '235' or '236' or '237')
                                                                <label>Cause (For review)</label>
                                                                @foreach (App\Models\Cause::all() as $key => $value)
                                                                    @if ($pwdpinfo->causeofd == $value->id)
                                                                        <input type="text" class="form-control"
                                                                            id="suggestcause" name="suggestcause"
                                                                            autocomplete="off"
                                                                            value="{{ $value->name }}">
                                                                    @endif
                                                                @endforeach
                                                            @endif
                                                            @if ($pwdpinfo->causeofd == '229' or '230' or '231' or '232' or '233' or '234' or '235' or '236' or '237')
                                                                <label>suggested cause (For review)</label>
                                                                <input type="text" class="form-control"
                                                                    id="suggestcause" name="suggestcause"
                                                                    autocomplete="off"
                                                                    value="{{ $pwdpinfo->suggestcause }}" readonly>
                                                                    <div class="form-row">
                                                                        <div class="form-holder form-holder-2">
                                                                <span style="margin-top: 4px; margin-left: -10px; font-size:12px; color: white;">Select Cause From below list if not exist select "Other" to add New Cause.</span>
                                                                        </div>
                                                                    </div>
                                                            @endif

                                                        </div>
                                                    </div>
                                                    <div class="form-row">
                                                    <div class="form-holder form-holder-2">
                                                        <label for="typeofd">Select Cause of Disability from the
                                                            System</label>
                                                        <select class="form-control"  onchange="yesnoCheck(this);" id="newcause" name="newcause" required>
                                                            <option selected disabled>Select Cause of Disability</option>
                                                            @foreach ($causeofds as $key => $value)
                                                                <option  value="{{ $value->id }}">{{ $value->name }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <div id="ifYes" style="display: none;" class="mt-2 mb-1">
                                                                    <label>Add New Cause of Disability</label>
                                                                    
                                                        <input type="hidden" class="form-control" id="lasttypeofd"
                                                        name="lasttypeofd" value="{{ $pwdpinfo->typeofd }}" readonly>
                                                                <input type="text" class="form-control"
                                                                    id="suggestcause" name="suggestcause"
                                                                    autocomplete="off">
                                                                    <button formaction="/storecauserefer" 
                                                                        type="submit" class="btn">Press Add</button>
                                                                    <label>If Not exist in the System Add First </label>
                                                                <!-- </form> -->
                                                        </div>
                                                    </div>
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
                                                     <div class="form-row">
                                                    <div class="form-holder form-holder-2">
                                                        @foreach (App\Models\Prosthesis::all() as $key => $value)
                                                            @if ($pwdpinfo->prosthisis == $value->id)
                                                                <label>Prosthisis</label>
                                                                <input type="text" value="{{ $value->name }}"
                                                                    readonly>
                                                                <input type="hidden" id="lastprosthisis"
                                                                    name="lastprosthisis"
                                                                    value="{{ $pwdpinfo->prosthisis }}" readonly>
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                </div>
                                                <div class="form-row">
                                                    <div class="form-holder form-holder-2">
                                                        @foreach (App\Models\Mequip::all() as $key => $value)
                                                            @if ($pwdpinfo->mequip == $value->id)
                                                                <label>Mequip</label>
                                                                <input type="text" value="{{ $value->name }}"
                                                                    readonly>
                                                                <input type="hidden" id="lastmequip"
                                                                    name="lastmequip" value="{{ $pwdpinfo->mequip }}"
                                                                    readonly>
                                                            @endif
                                                        @endforeach
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="notdis" id="notdis" style="display: none;">
                                                <label style="color:white ;">Not Disabled Fields<br>
                                                    Type/Cause/Nature/Prosthesis/mequip</label>
                                                <br>
                                                <br>
                                                <div class="row">
                                                    <div class="form-row">
                                                        <div class="form-holder form-holder-2">
                                                            @foreach (App\Models\Type::all() as $key => $value)
                                                                @if ('10' == $value->id)
                                                                    <label>Type</label>
                                                                    <input type="text" value="{{ $value->name }}"
                                                                        readonly>
                                                                    <input type="hidden" id="lasttypeofd"
                                                                        name="lasttypeofd"
                                                                        value="{{ $pwdpinfo->typeofd }}" readonly>
                                                                @endif
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="form-row">
                                                        <div class="form-holder form-holder-2">
                                                            <label>Cause</label>
                                                            <input type="text" value="Not Disabled" readonly>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="form-row">
                                                        <div class="form-holder form-holder-2">
                                                            <label>Nature</label>
                                                            <input type="text" value="Not Disabled" readonly>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="form-row">
                                                        <div class="form-holder form-holder-2">
                                                            <label>Prosthesis</label>
                                                            <input type="text" value="Not Disabled" readonly>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="form-row">
                                                        <div class="form-holder form-holder-2">
                                                            <label>Mequip</label>
                                                            <input type="text" value="Not Disabled" readonly>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="form-row" id="notDisRemarks">
                                                        <div class="form-holder form-holder-2">
                                                            <label for="" class="required">
                                                                Remarks For Not-Disabled
                                                            </label>
                                                            <input style="" class="form-control"
                                                                name="notdisableRemark" id="notdisableRemark"
                                                                rows="4">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @csrf
                                        </div>

                                    </section>




                                    <p align="center"> <button type="submit"
                                            formaction="{{ route('updatecause', $pwdpinfo->id) }}"
                                            class="button button1">Update Form</button></p>

                                </div>
                    </div>

                </div>
            </div>
            @endforeach
            </form>


            <script src="/js/jquery-3.3.1.min.js"></script>
            <script src="/js/jquery.steps.js"></script>
            <script src="/js/main.js"></script>
</body>

</html>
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

    function previewFile(input) {
        var file = $("input[type=file]").get(0).files[0];
        if (file) {
            var render = new FileReader();
            render.onload = function() {
                $('#previewImg1').attr("src", render.result);
            }
            render.readAsDataURL(file);
        }
    }
</script>





<script>
    function loadPreview(input, id) {
        id = id || '#preview_reportimage';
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
        id = id || '#preview_reportfile';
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
        id = id || '#preview_reportfile2';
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
