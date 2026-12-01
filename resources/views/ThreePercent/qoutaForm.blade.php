<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
    {{-- dropdown dependent link --}}

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

    <title>3% JOB QUOTA FOR PWD'S </title>
    <style>
        body {
            margin: 0;
            background-color: rgb(91, 91, 255);
        }

        .input-inp {
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .form-main {
            padding-top: 4rem;
        }

        .col-form-label {
            padding-right: 1px;
        }
    </style>
</head>

<body>
    <div class="container-fluid mt-4">
        <div class="row">

            <!-- Grid column -->
            <div class="col-md-3"></div>
            <div class="col-md-6">
                <div class="row justify-content-center pt-3 pb-2"
                    style="border-radius:2%; border: 3px solid #2d3748; background:#e7e7e7;">
                    <h1 class=" text-center font-bold font-up danger-text">
                        3% QOUTA PWD`s FORM
                    </h1>
                    <div class="col-md-12 py-3">
                        <style>
                            label {
                                font-weight: 900;
                            }
                        </style>
                        <form action="/qoutaFormPwd/store" autocomplete="off" class="form" role="form"
                            method="POST">
                            @csrf
                            <div class="row py-2">
                                <label class="col-lg-4 col-form-label form-control-label">Name of Administrative
                                    Department:</label>
                                <div class="col-lg-8">
                                    <select class="form-control" id="department" name="department">
                                        @foreach (App\Models\Department::all() as $key => $value)
                                            @if ($value->id == $employer->department_id)
                                                <option selected value="{{ $value->id }}">{{ $value->name }}
                                                </option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        <input type="hidden" name="subdepartment_id" value="{{ $employer->subdepartment_id ?? '' }}">
                            <div class="row py-2">
                                <label class="col-lg-4 col-form-label form-control-label">Name of Post</label>
                                <div class="col-lg-8">
                                    <select class="form-control" id="post_id" name="post_id">
                                        @foreach (App\Models\JobpostName::all() as $key => $value)
                                            @if ($value->id == $postname->postname)
                                                <option selected value="{{ $value->id }}">{{ $value->postname }}
                                                </option>
                                            @endif
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="row">
                                <label class="col-lg-4 col-form-label form-control-label">PWD`s CNIC:</label>
                                <div class="col-lg-8">
                                    <input class="form-control" maxlength="13" data-inputmask="'mask': '9999999999999'"
                                        placeholder="Enter PWD`s CNIC without Dashes Here..." type="text"
                                        id="cnic" name="cnic">
                                </div>
                            </div>
                            <div class="row">

                                <div class="col-md-3 my-3">
                                    <label class="col-form-label form-control-label">Registration PCRDP#</label>
                                </div>
                                <div class="col-md-2 my-3">
                                    <select class="form-control" id="regdt" name="regdt">
                                        <option value="">Select</option>
                                        @foreach (App\Models\Regdt::all() as $key => $value)
                                            <option value="{{ $value->name }}">{{ $value->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-2 my-3">
                                    <select class="form-control" id="regd" name="regd">
                                    </select>
                                </div>
                                <div class="col-md-2 my-3">
                                    <select class="form-control" id="regb" name="regb">
                                    </select>
                                </div>
                                <div class="col-md-1 my-4">
                                    <span class="" style="font-size: 11px;">-PB-</span>
                                </div>
                                <div class="col-md-2 my-3">
                                    <input type="text" placeholder="Reg num" class="form-control" id="regn"
                                        name="regn">
                                </div>
                                <input type="hidden" name="pwd">

                            </div>
                            <div class="col-lg-12 text-center py-2">
                                <button type="button" class="btn btn-lg btn-warning" onclick="fetchInputValues()"
                                    id="nextbtn">NEXT</button>
                            </div>
                            @php
                                $alltypes = \App\Models\Typeofd::all();
                            @endphp
                            <script>
                                var alltypes = @json($alltypes);

                                // console.log(alltypes);
                                function fetchInputValues() {
                                    var cnicValue = document.getElementById('cnic').value;
                                    var regdt = document.getElementById('regdt').value;
                                    var regd = document.getElementById('regd').value;
                                    var regb = document.getElementById('regb').value;
                                    var regn = document.getElementById('regn').value;

                                    if (cnicValue != '' || regn != '') {
                                        var pcrdp = "PCRDP/" + regdt + "/" + regd + "/" + regb + "-PB-" + regn;
                                        var cnic = cnicValue;

                                        $.ajax({
                                            url: "{{ url('get-pwds-by-cnic_pcrdp') }}",
                                            type: "POST",
                                            data: {
                                                cnic: cnic,
                                                pcrdp: pcrdp,
                                                _token: '{{ csrf_token() }}'
                                            },
                                            dataType: 'json',
                                            success: function(result) {
                                                retrievedPhone = result.pwd.phone;
                                                retrievedName = result.pwd.firstname + " " + result.pwd.lastname;
                                                retrievedCnic = result.pwd.cnic;
                                                console.log(result);

                                                $('#cnic').val(retrievedCnic);
                                                $('#name').val(retrievedName);
                                                $('#phone').val(retrievedPhone);
                                                $('#type').html('');
                                                alltypes.forEach(element => {
                                                    if (element.id == result.pwd.typeofd) {
                                                        $("#type").append('<option  selected value="' + element.id + '">' +
                                                            element.name + '</option>');
                                                    }
                                                });
                                            }
                                        });
                                        document.getElementById("pwdcheck").style.display = "block";
                                        document.getElementById("nextbtn").style.display = "none";
                                    } else {
                                        alert('Kindly insert CNIC OR PCRDP No. of PWD`s..!')
                                    }
                                }
                            </script>
                            <div class="pwdcheck" id="pwdcheck" style="display: none;">
                                <div class="row py-2">
                                    <label class="col-lg-4 col-form-label form-control-label">PWD`s
                                        Name:</label>
                                    <div class="col-lg-8">
                                        <input class="form-control" <?php echo ''; ?>
                                            placeholder="Enter PWD`s Name Here..." id="name" type="text"
                                            name="name">
                                    </div>
                                </div>
                                <div class="row py-2">
                                    <label class="col-lg-4 col-form-label form-control-label">PWD`s
                                        Phone No. :</label>
                                    <div class="col-lg-8">
                                        <input class="form-control" placeholder="Enter PWD`s Phone No Here..."
                                            type="text" name="phone" id="phone">
                                    </div>
                                </div>

                                <div class="row py-2">
                                    <label class="col-lg-4 col-form-label form-control-label">PWD's Disability
                                        Type:</label>
                                    <div class="col-lg-8">
                                        <select class="form-control" name="type" id="type">
                                            <option value="" selected disabled>Select PWD's Disability Type
                                            </option>
                                            {{-- @foreach (\App\Models\Type::all() as $type)
                                                <option disabled>ahsan ooo</option>
                                                <option value="{{ $type->id }}">{{ $type->name }}</option>
                                            @endforeach --}}
                                        </select>
                                    </div>
                                </div>


                                {{-- <div class="row py-2">
                                    <label class="col-lg-4 col-form-label form-control-label">PWD`s
                                        Post:</label>
                                    <div class="col-lg-8">
                                        <select class="form-control" id="post" name="post"
                                            onchange="GetPost(this);" required>
                                            <option disabled selected>Select Post For PWD`s</option>
                                            @foreach (App\Models\Pwddesignation::all() as $key => $value)
                                                @if ($value->department_id == $employer->department_id)
                                                    <option value="{{ $value->id }}">{{ $value->name }}</option>
                                                @endif
                                                @if ($value->id == 484)
                                                    <option value="{{ $value->id }}">{{ $value->name }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <div class="mt-3" id="ifYesPost" style="display: none;">
                                            <input type="text" placeholder="Please Add New Post For PWD`s..."
                                                class="form-control" id="addPost" name="addPost" autocomplete="off">
                                        </div>
                                        <script>
                                            function GetPost(that) {
                                                if (that.value == "484") {
                                                    document.getElementById("ifYesPost").style.display = "block";
                                                } else {
                                                    document.getElementById("ifYesPost").style.display = "none";
                                                }
                                            }
                                        </script>
                                    </div>
                                </div> --}}

                                <div class="col-lg-12 text-center py-2">
                                    <button class="btn btn-lg btn-success" type="submit">
                                        SUBMIT FORM
                                    </button>
                                </div>
                            </div>
                    </div>
                    </form>
                </div>
                <div class="col-md-3"></div>
            </div>
        </div>

    </div>
    </p>
    &nbsp;
    </div>


</body>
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
<script src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/3/jquery.inputmask.bundle.js"></script>
  <!-- Google tag (gtag.js) -->
  <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
  <script>
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'G-MEJMNHHFKH');
  </script>

<script>
    $(":input").inputmask();
</script>

</html>
