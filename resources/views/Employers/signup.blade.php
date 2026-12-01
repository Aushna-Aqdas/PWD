<head>
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <style>
        @media only screen and (min-width: 576px) {
            .lrnav {
                margin-bottom: 20px
            }
        }
    </style>
</head>
<nav class="navbar navbar-expand-lg bg-secondary text-uppercase text-sm-left fixed-top lrnav" id="mainNav">
    <div class="container">
        <a class="navbar-brand js-scroll-trigger" href="/"><i class="fas fa-wheelchair fa-2x"></i>{{ '__Employer Sign Up' }} </a>
        <button class="navbar-toggler navbar-toggler-right text-uppercase font-weight-bold bg-primary text-white rounded" type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
            <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ route('login') }}" class="text-sm text-gray-700 underline">Login</a>
            <i class="fas fa-bars"></i>
        </button>
        <div class="collapse navbar-collapse" id="navbarResponsive">
            <ul class="navbar-nav ml-auto">


                @if (Route::has('login'))

                @auth
                <li class="nav-item mx-0 mx-lg-1">
                    @if (auth()->user()->hasrole('Admin'))
                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/admindashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                    @elseif(auth()->user()->hasrole('employers'))
                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/employer/dashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                    @elseif(auth()->user()->hasrole('QA role'))
                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/vendordashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                    @elseif(auth()->user()->hasrole('thqswo'))
                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/thqdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                    @elseif(auth()->user()->hasrole('Medical Board'))
                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/MBdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                    @elseif(auth()->user()->hasrole('NASHEMAN'))
                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/SNASHEMANdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                    @elseif(auth()->user()->hasrole('PSPA'))
                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/PSPAdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                    @elseif(auth()->user()->hasrole('assessmentrechecking'))
                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/assessmentRecheckingDashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                    @elseif(auth()->user()->hasrole('FocalPerson'))
                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/focalperson/dashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                    @elseif(auth()->user()->hasrole('serviceprovider'))
                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/serviceprovider/dashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                    @elseif(auth()->user()->hasrole('BISP'))
                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/bisp/dashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                    @elseif(auth()->user()->hasrole('verifier'))
                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/verifier/dashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                    @elseif(auth()->user()->hasrole('campofficer'))
                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/campofficer/dashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                    @elseif(auth()->user()->hasrole('SED'))
                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/sed1-dashboard1') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                    @elseif(auth()->user()->hasrole('SDC'))
                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/pwd-dashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                    @elseif(auth()->user()->hasrole('SEDverifier'))
                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/seddashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                    @elseif(auth()->user()->hasrole('Assessment Board'))
                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/abdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                    @elseif(auth()->user()->hasrole('DD'))
                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/dddashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                    @elseif(auth()->user()->hasrole('AMIS'))
                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/amisdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                    @elseif(auth()->user()->hasrole('DO Welfare'))
                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ route('abdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                    @elseif(auth()->user()->hasrole('tevta'))
                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/DSdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                    @elseif(auth()->user()->hasrole('Vocational Trainer'))
                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ route('abdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                    @elseif(auth()->user()->hasrole('MS DHQ'))
                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ route('abdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                    @elseif(auth()->user()->hasrole('Drtc Swo'))
                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/DSdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                    @elseif(auth()->user()->hasrole('consultantdoc'))
                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/DSdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                    @elseif(auth()->user()->hasrole('Directorpcrdp'))
                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="/pwddashboard" class="text-sm text-gray-700 underline">Dashboard</a>
                     @elseif(auth()->user()->hasrole('Secretary'))
                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="/pwddashboard" class="text-sm text-gray-700 underline">Dashboard</a>
                     @elseif(auth()->user()->hasrole('minister'))
                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="/minister/dashboard" class="text-sm text-gray-700 underline">Dashboard</a>
                    @elseif(auth()->user()->hasrole('nadra'))
                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="/dashnadra" class="text-sm text-gray-700 underline">Dashboard</a>
                    @elseif(auth()->user()->hasrole('PAC'))
                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ route('pacdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                    @elseif(auth()->user()->hasrole('divisionaldirector'))
                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/filesentrydashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                    @elseif(auth()->user()->hasrole('vendor'))
                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/filesentrydashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                    @elseif(auth()->user()->hasrole('HCBOP'))
                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/dashboardtwo') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                    @else(auth()->user()->hasrole('user'))
                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/dashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                    @endif

                </li>
                @else
                <li class="nav-item mx-0 mx-lg-1"><a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ route('login') }}" class="text-sm text-gray-700 underline">Login</a></li>

                <li class="nav-item mx-0 mx-lg-1"><a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('employer/signup') }}" class="ml-4 text-sm text-gray-700 underline">Register</a></li>
                @endauth


                @endif
            </ul>
        </div>
    </div>
</nav>

<body style="margin-top: 130px; background-color: #6286C2;">
    <x-guest-layout>
        <x-jet-authentication-card>

            <x-slot name="logo">
                <x-jet-authentication-card-logo class="" />
            </x-slot>
            <x-jet-validation-errors class="mb-4" />
            <form method="POST" action="{{route('employer.create')}}">
                @csrf
                <div>
                    <x-jet-label for="name" value="{{ __('Name of Focal Person (فوکل پرسن کا نام)') }}" />
                    <x-jet-input id="name" placeholder="Please enter your Name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                </div>
                <div class="mt-3">
                    <x-jet-label value="{{ __('Focal Person Designation (فوکل پرسن کا عہدہ)') }}" />

                    <x-jet-input id="designation" placeholder="Please enter your designation" class="block mt-1 w-full" type="text" name="designation" required autofocus />
                    <!-- <select class="form-control" id="designation" name="designation" required>
                        <option value="">Select Designation</option>
                        @foreach (App\Models\Province::all() as $key => $value)
                            <option value="{{ $value->id }}">{{ $value->name }}</option>
                        @endforeach
                    </select> -->
                </div>
                <div class="mt-3">
                    <x-jet-label for="email" value="{{ __('Email (اى میل)') }}" />
                    <x-jet-input id="email" placeholder="Please enter email abc@def.com" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required />
                </div>
                <div class="mt-3">
                    <x-jet-label value="{{ __('CNIC (سی این آئی سی)') }}" />
                    <x-jet-input class="block mt-1 w-full" maxlength="13" data-inputmask="'mask': '9999999999999'" placeholder="Please enter your CNIC without dashes" type="text" id="cnic" name="cnic" :value="old('cnic')" required />
                </div>
                <div class="mt-3">
                    <x-jet-label value="{{ __('Phone no (فون نمبر)') }}" />
                    <small class="form-text text-muted">Please Enter Your Active Phone No. </small>
                    <x-jet-input class="block mt-1 w-full" maxlength="11" data-inputmask="'mask': '99999999999'" placeholder="Enter your Phone # without dashes like 0300111111." type="text" name="phoneno" :value="old('phoneno')" required />
                </div>

                <!-- <div class="mt-3">
                    <x-jet-label value="{{ __('Select Your Province  اپنا صوبہ منتخب کریں') }}" />
                    <select class="form-control" id="province" name="province" required>
                        <option value="">Select Province First</option>
                        @foreach (App\Models\Province::all() as $key => $value)
                            <option value="{{ $value->id }}">{{ $value->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mt-3">
                    <x-jet-label value="{{ __('Select Your Division  اپنا ڈویژن منتخب کریں') }}" />
                    <select class="form-control" id="division" name="division" required>
                    </select>
                </div>
                <div class="mt-3">
                    <x-jet-label value="{{ __('Select Your District  اپنا ضلع منتخب کریں') }}" />
                    <select class="form-control" id="district" name="district" required>
                    </select>
                    </select>
                </div>
                <div class="mt-3">
                    <x-jet-label value="{{ __('Select Your Tehsil اپنی تحصیل منتخب کریں۔') }}" />
                    <select class="form-control" id="board" name="tehsil" required>
                    </select>
                </div> -->
                <div class="mt-3">
                    <x-jet-label value="{{ __('Select Your Department اپنا محکمہ منتخب کریں۔') }}" />
                    <select class="form-control" id="department" name="department" onchange="GetDepartment(this);" required>
                        <option value="">Select Your Department</option>
                        @foreach (App\Models\Department::all() as $key => $value)
                        <option value="{{ $value->id }}">{{ $value->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mt-3" id="ifYesDepartment" style="display: none;">
                    <x-jet-label value="{{ __('Add Your Department اپنا محکمہ شامل کریں۔') }}" />
                    <input type="text" placeholder="Please Add Your Department..." class="form-control" id="addDepartment" name="addDepartment"  oninput="this.value = this.value.replace(/[^A-Za-z ]/g, '')" autocomplete="off" >
                </div>
                <!-- <div class="mt-3" id="dropdownSubDepartment">
                    <x-jet-label value="{{ __('Select Your Affiliated Sub-Department اپنا ذیلی محکمہ منتخب کریں۔') }}" />
                    <select class="form-control" id="subdepartment" name="subdepartment" onchange="GetSubDepartment(this);">
                    </select>
                </div>
                <div class="mt-3" id="ifYesSubDepartment" style="display: none;" >
                    <x-jet-label value="{{ __('Add Your Affiliated Sub-Department اپنا ذیلی محکمہ شامل کریں۔') }}" />
                    <input type="text" placeholder="Please Add Your Affiliated Sub-Department..."
                        class="form-control" id="addsubDepartment" name="addsubDepartment"
                        autocomplete="off">
                </div> -->
                <script>
                    function GetDepartment(that) {
                        if (that.value == "55") {
                            document.getElementById("ifYesDepartment").style.display = "block";
                            document.getElementById("ifYesSubDepartment").style.display = "block";
                            document.getElementById("dropdownSubDepartment").style.display = "none";
                        } else {
                            document.getElementById("ifYesDepartment").style.display = "none";
                            document.getElementById("ifYesSubDepartment").style.display = "none";
                            document.getElementById("dropdownSubDepartment").style.display = "block";
                        }
                    }
                    // function GetSubDepartment(that) {
                    //     if (
                    //         that.value == "336" ||
                    //         that.value == "337" ||
                    //         that.value == "338" ||
                    //         that.value == "339" ||
                    //         that.value == "340" ||
                    //         that.value == "341" ||
                    //         that.value == "342" ||
                    //         that.value == "343" ||
                    //         that.value == "344" ||
                    //         that.value == "345" ||
                    //         that.value == "346" ||
                    //         that.value == "347" ||
                    //         that.value == "348" ||
                    //         that.value == "349" ||
                    //         that.value == "350" ||
                    //         that.value == "351" ||
                    //         that.value == "352" ||
                    //         that.value == "353" ||
                    //         that.value == "354" ||
                    //         that.value == "355" ||
                    //         that.value == "356" ||
                    //         that.value == "357" ||
                    //         that.value == "358" ||
                    //         that.value == "359" ||
                    //         that.value == "360" ||
                    //         that.value == "361" ||
                    //         that.value == "362" ||
                    //         that.value == "363" ||
                    //         that.value == "364" ||
                    //         that.value == "365" ||
                    //         that.value == "366" ||
                    //         that.value == "367" ||
                    //         that.value == "368" ||
                    //         that.value == "369" ||
                    //         that.value == "370" ||
                    //         that.value == "371" ||
                    //         that.value == "372" ||
                    //         that.value == "373" ||
                    //         that.value == "374" ||
                    //         that.value == "375" ||
                    //         that.value == "376" ||
                    //         that.value == "377" ||
                    //         that.value == "378" ||
                    //         that.value == "379" ||
                    //         that.value == "380" ||
                    //         that.value == "381" ||
                    //         that.value == "382" ||
                    //         that.value == "383" ||
                    //         that.value == "384" ||
                    //         that.value == "385" ||
                    //         that.value == "386" ||
                    //         that.value == "387" ||
                    //         that.value == "388" ||
                    //         that.value == "389" ||
                    //         that.value == "390" )
                    //     {
                    //         document.getElementById("ifYesSubDepartment").style.display = "block";
                    //     } else {
                    //         document.getElementById("ifYesSubDepartment").style.display = "none";
                    //     }
                    // }
                </script>
                <!-- <div class="mt-3">
                    <x-jet-label value="{{ __('Write Your Company Name اپنی کمپنی کا نام لکھیں۔') }}" />
                    <input type="text" name="company" id="company" class="form-control">
                </div> -->

                <div class="mt-3">
                    <x-jet-label for="password" value="{{ __('Password (پاس ورڈ)') }}" />
                    <x-jet-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
                </div>

                <div class="mt-3">
                    <x-jet-label for="password_confirmation" value="{{ __('Confirm Password (پاس ورڈ کی تصدیق کریں)') }}" />
                    <x-jet-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
                </div>

                <input type="hidden" name="roles" value="employers">
                <div class="flex items-center justify-end mt-4">
                    <a class="underline text-sm text-gray-600 hover:text-gray-900" href="{{ route('login') }}">
                        {{ __('Already registered?') }}
                    </a>
                    <x-jet-button class="ml-4">
                        {{ __('Register') }}
                    </x-jet-button>
                </div>
            </form>
        </x-jet-authentication-card>
    </x-guest-layout>
</body>
<script>
    $(document).ready(function() {
        $('#province').on('change', function() {
            var province_id = this.value;
            $("#division").html('');
            $.ajax({
                url: "{{ url('get-bdivisions-by-province') }}",
                type: "POST",
                data: {
                    province_id: province_id,
                    _token: '{{ csrf_token() }}'
                },
                dataType: 'json',
                success: function(result) {
                    $('#division').html('<option value="">Select Division</option>');
                    $.each(result.bdivisions, function(key, value) {
                        $("#division").append('<option value="' + value.id + '">' +
                            value.name + '</option>');
                    });
                }
            });
        });
        $('#division').on('change', function() {
            var division_id = this.value;
            $("#district").html('');
            $.ajax({
                url: "{{ url('get-bdistricts-by-division') }}",
                type: "POST",
                data: {
                    division_id: division_id,
                    _token: '{{ csrf_token() }}'
                },
                dataType: 'json',
                success: function(result) {
                    $('#district').html('<option value="">Select District</option>');
                    $.each(result.bdistricts, function(key, value) {
                        $("#district").append('<option value="' + value.id + '">' +
                            value.name + '</option>');
                    });
                }
            });
        });
        // tehsil fix
        $('#district').on('change', function() {
            var bdistrict_id = this.value;
            $("#board").html('');
            $.ajax({
                url: "{{ url('get-btehsils-by-bdistrict') }}",
                type: "POST",
                data: {
                    bdistrict_id: bdistrict_id,
                    _token: '{{ csrf_token() }}'
                },
                dataType: 'json',
                success: function(result) {
                    $('#board').html('<option value="">Select Tehsil</option>');
                    $.each(result.mboards, function(key, value) {
                        $("#board").append('<option value="' + value.id + '">' +
                            value.name + '</option>');
                    });
                }
            });
        });
        // tehsil fix
        $('#department').on('change', function() {
            var department_id = this.value;
            $("#subdepartment").html('');
            $.ajax({
                url: "{{ url('get-subdepartment-by-department') }}",
                type: "POST",
                data: {
                    department_id: department_id,
                    _token: '{{ csrf_token() }}'
                },
                dataType: 'json',
                success: function(result) {
                    $('#subdepartment').html('<option value="">Select Sub-Department</option>');
                    $.each(result.subdepartments, function(key, value) {
                        $("#subdepartment").append('<option value="' + value.id + '">' +
                            value.name + '</option>');
                    });
                }
            });
        });
    });
</script>

{{-- for CNIC Validation --}}

<script src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/3/jquery.inputmask.bundle.js"></script>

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

<script>
    $(":input").inputmask();
</script>
<!-- u -->