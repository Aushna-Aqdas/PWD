@extends('frontside.layouts.app')
@section('content')

    <style>
        label {
            color: white;
            font-family: 'Poppins', sans-serif;
            font-size: 20px;
            line-height: 1.15;
            -webkit-text-size-adjust: 100%;
            width: 100%;
        }

        .form-control {
            width: 80%;
            background-color: white;
            color: black;
        }

        form::-webkit-scrollbar {
            display: none;
        }

        .row {
            padding: 0%;
        }

        html {
            line-height: 1.15;
            -webkit-text-size-adjust: 100%;
            width: 100%;
            height: 100%;
        }

        /* width */
        .text-left::-webkit-scrollbar {
            width: 15px;
            height: 15px;
        }

        /* Track */
        .text-left::-webkit-scrollbar-track {
            box-shadow: inset 0 0 35px white;
            width: 25px;
            border-radius: 0px;
        }

        .text-left::-webkit-scrollbar-thumb {
            background: rgb(128, 128, 128);
            border-radius: 15px;
        }

        @media screen and (min-height: 0px) and (max-height: 600px) {
            .bd-bg {
                position: relative;
                overflow-x: auto;
                overflow-y: auto;
                height: 110%;
            }
        }
    </style>



    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Whoops!</strong> There were some problems with your input.<br><br>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif



    <div class="container">


        <form action="{{ route('serviceprovider.enabledrequeststore', $user_id) }}" method="POST" enctype="multipart/form-data"
            style="background-color:rgba(9, 15, 46, 0.4); margin-left:0%; margin-right:0%; margin-top:5%; margin-bottom:5%;">
            @csrf
            <div class="text-left"
                style="overflow-y:scroll; height:550px; overflow-x:hidden; margin-left:3%; margin-right:0%; margin-top:2%; margin-bottom:2%;">

                <br>

                <div class="text-center"
                    style="background-color: #e07c1f; display:inherit; font-weight:40px; padding:2px; margin-top:0%; margin-bottom:2%; margin-left:25%; margin-right:25%; float:center; color:white;">
                    <h2>{{ __('Applicant Profile') }}</h2>
                </div>
                <br>
                <br>

                @foreach ($info as $info)
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-4">
                                        <br>
                                        <label class = "required" for="">{{ __('Applicant Picture') }}</label>
                                    </div>
                                    <div class="col-md-4">
                                        <td><img src="https://dpmis.punjab.gov.pk/uploads/profileimg/{{ $info->image }}"alt="Image {{ $info->image }}"
                                                style="max-width:100px;" /></td>
                                        <input type= "hidden" name="image" id="image" class="form-control"
                                            value="{{ $info->image }}" style="max-width:100px;">
                                            <input type="hidden" name="user_id" value="{{ $user_id }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class = "required" for="">{{ __('PCRDP Number') }}</label>
                                <input readonly type="text" class="form-control" placeholder="Enter your full name"
                                    id="mention" value="{{ $pcrdpno }}" name="mention" required>
                            </div>
                        </div>
                    </div>



                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class = "required" for="">Full Name </label>
                                <input readonly type="text" class="form-control" placeholder="Enter your full name"
                                    id="fullname" value = "{{ $info->firstname }} {{ $info->lastname }}" name="fullname"
                                    required>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class = "required" for="">{{ __('Father Name') }}</label>
                            <input readonly type="text" class="form-control" value ="{{ $info->father_spouse_name }}"
                                placeholder="Enter your father's name" id="fname" name="fname" required>
                        </div>


                        <div class="col-md-4">
                            <div class="form-group">
                                <label>{{ __('Age') }}</label>
                                <h3 style="color:32A80F  align:left;" class="form-control" id="result" name= 'result'
                                    value = ""></h3>
                            </div>
                        </div>
                    </div>


                    <div class="row">

                        <div class="col-md-4">
                            <div class="form-group">
                                <label class = "required" for="">{{ __('Date of Birth') }}</label>
                                <input readonly type="date" class="form-control" value ="{{ $info->dob }}"
                                    name='dob' id= "dob" required>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label class = "required" for="">{{ __('Gender') }}</label>
                                <input readonly type="text" class="form-control" value ="{{ $info->gender }}"
                                    name='gender' id= "gender" required>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label class = "required" for="">{{ __('CNIC/B-Form') }}</label>
                                <input type="text" class="form-control" placeholder="" id="cnic" name="cnic"
                                    value="{{ $user[0]['cnic'] }}" readonly>
                            </div>
                        </div>

                    </div>


                    <div class="row">

                        <div class="col-md-4">
                            <label class = "required" for="">{{ __('Disability Types') }}</label>
                            @foreach ($type as $dtype)
                                @if ($info->typeofd == $dtype['id'])
                                    <input readonly type="text" class="form-control" id="dtype" name="dtype"
                                        value="{{ $dtype['name'] }}">
                                @endif
                            @endforeach
                            </select>
                            @error('dtype')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class = "required" for="">{{ __('Nature of Disability') }}</label>
                                @foreach ($nature as $dnature)
                                    @if ($info->natureofd == $dnature['id'])
                                        <input readonly type="text" class="form-control" id="dnature"
                                            name="dnature" value="{{ $dnature['name'] }}">
                                    @endif
                                @endforeach
                            </div>
                        </div>

                        <div class="col-md-4">
                            <label class = "required" for="">{{ __('Cause of Disability') }}</label>
                            @foreach ($cause as $dcause)
                                @if ($info->causeofd == $dcause['id'])
                                    <input readonly type="text" class="form-control" id="dcause" name="dcause"
                                        value="{{ $dcause['name'] }}">
                                @endif
                            @endforeach
                        </div>


                    </div>

                    <div class="row">



                        <div class="col-md-4">
                            <div class="form-group">
                                <label class = "required" for="">{{ __('Contact Number') }}</label>
                                <input type="text" class="form-control" placeholder="Enter your Mobile number"
                                    id="contact" value ="{{$user[0]['contact']}}" name="contact" required>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>{{ __('Email Address') }}</label>
                                <input type="text" class="form-control" placeholder="Enter your Email Address"
                                    id="email" name="email" value ="">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label class = "required" for="">{{ __('Postal Code') }}</label>
                                <input type="text" class="form-control" placeholder="Your postal code"
                                    id="postalcode" name="postalcode" required>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="aprovince" class="">{{ __('Province') }}</label>

                                @if ($info->province != null)
                                    @foreach ($provinces as $key => $value)
                                        @if ($info->province == $value['id'])
                                            <input type="text" readonly class="form-control" id="province"
                                                name="province" value ="{{ $value['pname'] }}">
                                        @endif
                                    @endforeach
                                @else
                                    <input type="text" readonly class="form-control" value ="NULL">
                                @endif


                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="adistrict" class="">{{ __('District') }}</label>
                                @foreach ($districts as $key => $value)
                                    @if ($info->district == $value['id'])
                                        <input type="text" readonly class="form-control" id="district"
                                            name="district" value ="{{ $value['dis_name'] }}">
                                    @endif
                                @endforeach

                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="tehsil" class="">{{ __('Tehsil') }}</label>

                                @if ($info->tehsil != null)
                                    @foreach ($tehsils as $key => $value)
                                        @if ($info->tehsil == $value['id'])
                                            <input type="text" readonly class="form-control" id="tehsil"
                                                name="tehsil" value ="{{ $value['tehsil_name'] }}">
                                        @endif
                                    @endforeach
                                    
                                @else
                                    <input type="text" readonly class="form-control" value ="NULL">
                                @endif


                            </div>
                        </div>
                    </div>

                    @if (!empty($typeproduct))
                    <div class="row">

                        <div class="col-md-4">
                            <div class="form-group">
                                <label class = "required" for="">{{ __('Applicant Occupation') }}</label>
                                <select name="occupation" class="form-control" id="occupation" placeholder=""
                                    name="occupation">
                                    <option disable>Select single option</option>
                                    <option>Employed</option>
                                    <option>Business/self-Employed</option>
                                    <option>Dependent/Unemployed</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label class = "required" for="">{{ __('Family Monthly Income') }}</label>
                                <select name="income" class="form-control" id="income" placeholder=""
                                    name="income">
                                    <option disable>Select single option</option>
                                    <option>0-25k</option>
                                    <option>25k-50k</option>
                                    <option>50k-100k</option>
                                    <option>100k and above</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    @endif
                    <div class="row">

                        <div class="col-md-12">
                            <div class="form-group">
                                <label class = "required" for="">{{ __('Residental Address') }}</label>
                                <input type="text" readonly class="form-control" placeholder="Enter your Address"
                                    id="raddress" name="raddress" value ="{{ $info->paddress }}" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label class = "required" for="">{{ __('Permanent Address') }}</label>
                                <input type="text" readonly class="form-control" placeholder="Enter your Address"
                                    id="paddress" name="paddress" value ="{{ $info->ppaddress }}" required>
                            </div>
                        </div>
                    </div>


                    <div class="row">

                        <div class="col-md-12">
                            <div class="form-group">
                                <label style="color:orange">* Right now only off the shelves product are being sponsered
                                    while in future customized products will also be catered</label>
                                <label class = "required" for="">{{ __('Product') }}</label>
                                @if (!empty($typeproduct))
                                    <select class="form-control" id="product" name="product">

                                        <option value="">Select Product</option>
                                        @foreach ($typeproduct as $tprod)
                                            <option id="product" name="product" value="{{ $tprod['id'] }}">
                                                {{ $tprod['name'] }}</option>
                                        @endforeach
                                    @else
                                        <h1 style="color:white;">No Product Available</h1>
                                @endif
                                </select>
                            </div>
                        </div>

                    </div>

                    @if (!empty($typeproduct))
                    <div class="row">
                        <div class="col-md-8">
                            <div id="radio">
                                <label class="required">Do you want to write additional details/specifications for
                                    Product?</label>
                                <div class="form-check form-check-inline">
                                    <input onchange="yesnoCheck5(this);" class="form-check-input" name="addition"
                                        type="radio" id="addition" value="Yes" autocomplete="Yes" autofocus>
                                    <label class="form-check-label" for="Yes">{{ __('Yes') }}</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input onchange="yesnoCheck5(this);" class="form-check-input" name="addition"
                                        type="radio" id="addition" value="No" autocomplete="No" autofocus>
                                    <label class="form-check-label"for="No">{{ __('No') }}</label>
                                    <br>

                                </div>

                                <div class="form-group" id="productcomments" style="display:none;">
                                    <br>

                                    <label for="">Write Comments Here:</label>

                                    <input type="text" class="form-control" placeholder="Write your comments"
                                        id="productcomments" name="productcomments">
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                    <div class="col-md-4">

                    </div>
                @endforeach

                <div class="row">
                    <div class="col-md-12">

                      @if (!empty($typeproduct))
                        <button type="submit" class="btn btn-primary"
                            style="float:right; background-color: #cc8c42; color:white; margin-bottom:2%; ">Submit</button>
                        <br>
                      @endif
                    </div>
                </div>
            </div>
    </div>
    </div>

    <!-- <button type="submit" class="btn btn-primary">Submit</button> -->
    </div>
    </form>

    </div>

    <script>
        function yesnoCheck5(that) {

            if (that.value == "Yes") {



                document.getElementById("productcomments").style.display = "block";

            } else {

                document.getElementById("productcomments").style.display = "none";

            }

        }
    </script>
    <script>
        $(document).ready(function() {

            var userinput = document.getElementById("dob").value;

            var dob = new Date(userinput);


            //calculate month difference from current date in time
            var month_diff = Date.now() - dob.getTime();

            //convert the calculated difference in date format
            var age_dt = new Date(month_diff);

            //extract year from date
            var year = age_dt.getUTCFullYear();

            //now calculate the age of the user
            var age = Math.abs(year - 1970);
            console.log(age);
            //display the calculated age
            return document.getElementById("result").innerHTML = +age + " year ";

        });
    </script>

    <script>
        $(document).ready(function() {
            $('#aprovince').on('change', function() {
                var province_id = this.value;
                console.log("hello");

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
                        $.each(result.data, function(key, value) {
                            $("#adistrict").append('<option value="' + value.id + '">' +
                                value.dis_name + '</option>');
                        });
                        $('#aboard').html('<option value="">Select District First</option>');
                        $('#adate').html('<option value="">Select board First</option>');
                    }
                });
            });
            // tehsil fix
            $('#adistrict').on('change', function() {
                var zdistrict_id = this.value;
                $("#aboard").html('');
                $.ajax({
                    url: "{{ url('get-btehsils-by-bdistrict') }}",
                    type: "POST",
                    data: {
                        zdistrict_id: zdistrict_id,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function(result) {
                        $('#aboard').html('<option value="">Select Tehsil</option>');
                        $.each(result.data, function(key, value) {
                            $("#aboard").append('<option value="' + value.id + '">' +
                                value.tehsil_name + '</option>');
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

@endsection
