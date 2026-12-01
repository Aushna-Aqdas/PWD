@extends('frontside.layouts.app')
@section('style')
    <style>
    </style>
@endsection
@section('content')
    <div class="container">
        <div class="" style="margin-left:17%;">
            {{-- Create BM user --}}

            <head>


                <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css'>

                <link rel='stylesheet'
                    href='https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.0.0-beta/css/bootstrap.min.css'>

                <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/mdbootstrap/4.4.1/css/mdb.min.css'>
                <link rel="stylesheet" href="/css/style1.css">

            </head>

            <style>
                .dxcaption {
                    font-weight: 900;
                }

                .button {
                    border: none;
                    color: white;
                    padding: 5px 10px;
                    text-align: center;
                    text-decoration: none;
                    display: inline-block;
                    font-size: 14px;
                    margin: 2px 1.5px;
                    transition-duration: 0.4s;
                    cursor: pointer;
                }

                .button1 {
                    background-color: white;
                    color: black;
                    border: 2px solid #4CAF50;
                    border-radius: 6px;
                }

                .button1:hover {
                    background-color: #4CAF50;
                    color: white;
                    border-radius: 6px;
                }
            </style>
            <!-- <button> registration css -->
            </header>



            <div class="container">
                <div class="row justify-content-center" style="margin:20px;">
                    <div class="col-md-7">
                        @if (Session::has('message'))
                            <p class="alert alert-success">{{ Session::get('message') }}</p>
                        @endif
                        @error('server')
                            <div class="alert alert-danger">
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="card">
                            <div class="card-header"
                                style="text-align: center;background-color:#588739;color:white;font-size:200%;">
                                <b>{{ __('بیت المال رجسٹریشن') }}</b>
                            </div>

                            <div class="card-body">
                                <form method="POST" action="/serviceprovider/bmuserstore">
                                    @csrf

                                    <div>
                                     <label for="name" class="col-md-8 col-form-label text-md-end"
    style="margin-left:45%;">{{ __(':نام بمطابق شناختی کارڈ (انگریزی میں)') }}</label>
                                        <div class="form group">
                                            <input style="border-radius:15px;" id="name" type="text"
                                                class="form-control @error('name') is-invalid @enderror" name="name"
                                                value="{{ old('name') }}" required autocomplete="name" oninput="validateInput(event)"  autofocus>

                                            @error('name')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>


                                    </div>


                                    <div>

                                        <label for="cnic" class="col-md-6 col-form-label text-md-end"
                                            style="margin-left:68%;">{{ __(':شناختی کارڈ نمبر') }}</label>
                                        <div class="form group"style="border-radius:15px;">
                                            <input style="border-radius:15px;" id="cnic" type="text"
                                                class="form-control @error('cnic') is-invalid @enderror" name="cnic"
                                                value="{{ old('cnic') }}" required autocomplete="cnic" autofocus>

                                            @error('cnic')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>

                                    </div>

                                    <div>
                                        <label for="email" class="col-md-6 col-form-label text-md-end"
                                            style="margin-left:67%;">{{ __(':(optional)ای میل') }}</label>
                                        <div class="form group"style="border-radius:15px;">
                                            <input style="border-radius:15px;" id="email" type="email"
                                                class="form-control @error('email') is-invalid @enderror" name="email"
                                                value="{{ old('email') }}" autocomplete="email">

                                            @error('email')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>

                                    </div>
                                    <div>
                                        <label for="contact" class="col-md-6 col-form-label text-md-end"
                                            style="margin-left:77%;">{{ __(':موبائل نمبر') }}</label>
                                        <div class="form group"style="border-radius:15px;">
                                            <input id="contact" style="border-radius:15px;" type="text"
                                                class="form-control @error('contact') is-invalid @enderror" name="contact"
                                                value="{{ old('contact') }}" required autocomplete="contact" autofocus>

                                            @error('contact')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>

                                    </div>

                                    <!-------province-------->
                                    <div>
                                        <label class="col-md-4 col-form-label text-md-end"
                                            style="margin-left:86%;">صوبہ</label>
                                        <div class="form group"style="border-radius:15px;">
                                            <select class="form-control" name= "province_id" id="province-dropdown"
                                                style="border-radius:15px;" required>
                                                <option style="text-align: right;">صوبہ منتخب کریں</option>
                                                @foreach ($provinces as $key => $value)
                                                    <option value="{{ $value->id }}">
                                                        {{ $value->pname }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <!-------division-------->
                                    <div>
                                        <label class="col-md-4 col-form-label text-md-end"
                                            style="margin-left:85%;">ڈویژن</label>
                                        <div class="form group"style="border-radius:15px;">
                                            <select class="form-control" name= "division_id" id="division-dropdown"
                                                style="border-radius:15px;" required>
                                            </select>
                                        </div>
                                    </div>

                                    <!-------district-------->
                                    <div>
                                        <label class="col-md-4 col-form-label text-md-end"
                                            style="margin-left:88%;">ضلع</label>
                                        <div class="form group" style="border-radius:15px;">
                                            <select class="form-control" name= "district_id" id="district-dropdown"
                                                style="border-radius:15px;" required>
                                            </select>
                                        </div>

                                    </div>
                                    <!-------tehsil-------->
                                    <div>
                                        <label class="col-md-4 col-form-label text-md-end"
                                            style="margin-left:84%;">تحصیل</label>
                                        <div class="form group" style="border-radius:15px;">
                                            <select class="form-control" name= "tehsil_id" id="tehsil-dropdown"
                                                style="border-radius:15px;" required>
                                            </select>
                                            @error('tehsil_id')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div>
                                        <label for="password" class="col-md-6 col-form-label text-md-end"
                                            style="margin-left:81%;">{{ __('پاس ورڈ') }}</label>
                                        <div class="form group">
                                            <input id="password" type="password"
                                                class="form-control @error('password') is-invalid @enderror"
                                                name="password" required autocomplete="new-password"
                                                style="border-radius:15px;">

                                            @error('password')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>

                                    <div>
                                        <label for="password-confirm" class="col-md-6 col-form-label text-md-end"
                                            style="margin-left:62%;">{{ __('پاس ورڈ کی تصدیق') }}</label>
                                        <div class="form group">
                                            <input id="password-confirm" type="password" class="form-control"
                                                name="password_confirmation" required autocomplete="new-password"
                                                style="border-radius:15px;">
                                        </div>
                                    </div>

                                    <input type="hidden" name="roles" value="user">

                                    <div class="row mb-0">
                                        <div class="col-md-6 offset-md-4">
                                            <button type="submit" class="btn btn-primary"
                                                style="margin-top:10%;background-color:#588739; color:white; border-radius:15px;">
                                                {{ __('Register') }}
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
@section('script')
    <script type="text/javascript" src="https://code.jquery.com/jquery-1.8.2.js"></script>
    <script>
        // Function to validate input for English characters
        function validateInput(event) {
            // Get the input value
            var inputValue = event.target.value;

            // Regular expression to match only English characters
            var englishRegex = /^[a-zA-Z\s]*$/;

            // Check if the input matches the regular expression
            if (!englishRegex.test(inputValue)) {
                // If the input doesn't match, prevent the default behavior
                event.preventDefault();
            }
        }
    </script>
    <script>
        $(document).ready(function() {

            $('#cnic').change(function() {
                district = $('#cnic').val();
                console.log(district)
                $.ajax({
                    url: "/serviceprovider/registercopy",
                    type: 'GET',
                    data: {
                        id: district,

                        _token: '{{ csrf_token() }}'

                    },
                    dataType: 'JSON',
                    success: function(data) {
                        if (data != []) {

                            console.log(data);
                            document.getElementById('name').value = data[0].name;
                            document.getElementById('email').value = data[0].email;
                            document.getElementById('contact').value = data[0].contact;
                            document.getElementById('province-dropdown').value = data[0]
                                .province_id;

                            $.ajax({
                                url: "{{ url('serviceprovider/get-divisions-by-province') }}",
                                type: "post",
                                data: {
                                    province_id: data[0].province_id,
                                    _token: '{{ csrf_token() }}'
                                },
                                dataType: 'json',
                                success: function(result) {
                                    $('#division-dropdown').html(
                                        '<option value="">ڈویژن منتخب کریں</option>'
                                        );
                                    $.each(result.divisions, function(key, value) {
                                        if (value.id == data[0]
                                            .division_id) {
                                            $("#division-dropdown").append(
                                                '<option selected value="' +
                                                value.id + '">' + value
                                                .divname + '</option>');
                                        } else {
                                            $("#division-dropdown").append(
                                                '<option  value="' +
                                                value.id + '">' + value
                                                .divname + '</option>');

                                        }

                                    });
                                    $('#district-dropdown').html(
                                        '<option value="">پہلے ڈویژن کا انتخاب کریں</option>'
                                        );

                                    $('#tehsil-dropdown').html(
                                        '<option value="">پہلے ضلع کا انتخاب کریں</option>'
                                        );

                                    $('#library_id').html(
                                        '<option value="">تحصیل منتخب کریں۔</option>'
                                        );
                                }
                            });

                            $.ajax({
                                url: "{{ url('serviceprovider/get-districts-by-division') }}",
                                type: "post",
                                data: {
                                    division_id: data[0].division_id,
                                    _token: '{{ csrf_token() }}'
                                },
                                dataType: 'json',
                                success: function(result) {
                                    $('#district-dropdown').html(
                                        '<option value="">ضلع منتخب کریں</option>'
                                        );
                                    $.each(result.districts, function(key, value) {
                                        if (value.id == data[0]
                                            .district_id) {

                                            $("#district-dropdown").append(
                                                '<option selected value="' +
                                                value.id + '">' + value
                                                .dname + '</option>');

                                        } else {

                                            $("#district-dropdown").append(
                                                '<option  value="' +
                                                value.id + '">' + value
                                                .dname + '</option>');

                                        }
                                    });

                                }
                            });

                            $.ajax({
                                url: "{{ url('serviceprovider/get-tehsils-by-district') }}",
                                type: "post",
                                data: {
                                    district_id: data[0].district_id,
                                    _token: '{{ csrf_token() }}'
                                },
                                dataType: 'json',
                                success: function(result) {
                                    $('#tehsil-dropdown').html(
                                        '<option value="">تحصیل منتخب کریں</option>'
                                        );
                                    $.each(result.tehsils, function(key, value) {
                                        if (value.id == data[0].tehsil_id) {

                                            $("#tehsil-dropdown").append(
                                                '<option selected value="' +
                                                value.id + '">' + value
                                                .tname + '</option>');
                                        } else {
                                            $("#tehsil-dropdown").append(
                                                '<option value="' +
                                                value.id + '">' + value
                                                .tname + '</option>');

                                        }
                                    });
                                }
                            });





                        }
                    }

                });
            });
            $('#province-dropdown').on('change', function() {
                var province_id = this.value;
                $("#division-dropdown").html('');
                $.ajax({
                    url: "{{ url('serviceprovider/get-divisions-by-province') }}",
                    type: "post",
                    data: {
                        province_id: province_id,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function(result) {
                        $('#division-dropdown').html(
                            '<option value="">ڈویژن منتخب کریں</option>');
                        $.each(result.divisions, function(key, value) {
                            $("#division-dropdown").append('<option value="' + value
                                .id + '">' + value.divname + '</option>');
                        });
                        $('#district-dropdown').html(
                            '<option value="">پہلے ڈویژن کا انتخاب کریں</option>');

                        $('#tehsil-dropdown').html(
                            '<option value="">پہلے ضلع کا انتخاب کریں</option>');

                        $('#library_id').html('<option value="">تحصیل منتخب کریں۔</option>');
                    }
                });
            });
            $('#division-dropdown').on('change', function() {
                var division_id = this.value;
                $("#district-dropdown").html('');
                $.ajax({
                    url: "{{ url('serviceprovider/get-districts-by-division') }}",
                    type: "post",
                    data: {
                        division_id: division_id,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function(result) {
                        $('#district-dropdown').html(
                            '<option value="">ضلع منتخب کریں</option>');
                        $.each(result.districts, function(key, value) {
                            $("#district-dropdown").append('<option value="' + value
                                .id + '">' + value.dname + '</option>');
                        });
                    }
                });
            });
            $('#district-dropdown').on('change', function() {
                var district_id = this.value;
                $("#tehsil-dropdown").html('');
                $.ajax({
                    url: "{{ url('serviceprovider/get-tehsils-by-district') }}",
                    type: "post",
                    data: {
                        district_id: district_id,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function(result) {
                        $('#tehsil-dropdown').html(
                            '<option value="">تحصیل منتخب کریں</option>');
                        $.each(result.tehsils, function(key, value) {
                            $("#tehsil-dropdown").append('<option value="' + value.id +
                                '">' + value.tname + '</option>');
                        });
                    }
                });
            });
            $('#tehsil-dropdown').on('change', function() {
                var tehsil_id = this.value;
                $("#library_id").html('');
                $.ajax({
                    url: "{{ url('serviceprovider/get-librarys-by-tehsil') }}",
                    type: "post",
                    data: {
                        tehsil_id: tehsil_id,
                        _token: '{{ csrf_token() }}'
                    },
                    dataType: 'json',
                    success: function(result) {
                        $('#library_id').html('<option value="">Select Library </option>');
                        $.each(result.libraries, function(key, value) {
                            $("#library_id").append('<option  value="' + value.id +
                                '">' + value.libname + '</option>');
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

@endsection
