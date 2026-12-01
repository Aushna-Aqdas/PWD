<head>
    <link href="css/styles.css" rel="stylesheet" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>

    <style>
        @media only screen and (min-width: 576px) {
            .lrnav {
                margin-bottom: 20px
            }

            .main-row {
                padding-left: 22px;
                padding-right: 22px;
            }
        }

        .lg\:-mx-4 {
            background: #6286c2 !important;
            padding-top: 10px !important;
            padding-bottom: 10px !important;
        }

        .shadow-md {
            border: 2px solid black;

        }
    </style>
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
<nav class="navbar navbar-expand-lg bg-secondary text-uppercase text-sm-left fixed-top lrnav" id="mainNav">
    <div class="container">
        <a class="navbar-brand js-scroll-trigger" href="/"><i class="fas fa-wheelchair fa-2x"></i>{{ "__PWD's" }}
        </a>
        {{-- <a class="navbar-brand js-scroll-trigger" href="/we" ><i class="fas fa-wheelchair fa-2x"></i>{{"__PWD's"}} </a> --}}

        <button class="navbar-toggler navbar-toggler-right text-uppercase font-weight-bold bg-primary text-white rounded"
            type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive"
            aria-expanded="false" aria-label="Toggle navigation">
            <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ route('login') }}"
                class="text-sm text-gray-700 underline">Login</a>
            <i class="fas fa-bars"></i>
        </button>
        <div class="collapse navbar-collapse" id="navbarResponsive">
            <ul class="navbar-nav ml-auto">


                @if (Route::has('login'))

                    @auth

                        {{-- <!-- <li class="nav-item mx-0 mx-lg-1"> <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/dashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a></li> --> --}}
                        <li class="nav-item mx-0 mx-lg-1">

                            {{-- <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"> --}}
                            @if (auth()->user()->hasrole('Admin'))
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                    href="{{ url('/admindashboard') }}"
                                    class="text-sm text-gray-700 underline">Dashboard</a>
                            @elseif(auth()->user()->hasrole('FocalPerson'))
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                    href="{{ url('/focalperson/dashboard') }}"
                                    class="text-sm text-gray-700 underline">Dashboard</a>
                            @elseif(auth()->user()->hasrole('QA role'))
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                    href="{{ url('/vendordashboard') }}"
                                    class="text-sm text-gray-700 underline">Dashboard</a>
                            @elseif(auth()->user()->hasrole('Medical Board'))
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                    href="{{ url('/MBdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                            @elseif(auth()->user()->hasrole('Assessment Board'))
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                    href="{{ url('/abdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                            @elseif(auth()->user()->hasrole('DD'))
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                    href="{{ url('/dddashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                            @elseif(auth()->user()->hasrole('AMIS'))
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                    href="{{ url('/amisdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                            @elseif(auth()->user()->hasrole('DO Welfare'))
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                    href="{{ route('abdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                            @elseif(auth()->user()->hasrole('tevta'))
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                    href="{{ url('/DSdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                            @elseif(auth()->user()->hasrole('Vocational Trainer'))
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                    href="{{ route('abdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                            @elseif(auth()->user()->hasrole('MS DHQ'))
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                    href="{{ route('abdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                            @elseif(auth()->user()->hasrole('Drtc Swo'))
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                    href="{{ url('/DSdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                            @elseif(auth()->user()->hasrole('consultantdoc'))
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                    href="{{ url('/DSdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                            @elseif(auth()->user()->hasrole('Directorpcrdp'))
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="/pwddashboard"
                                    class="text-sm text-gray-700 underline">Dashboard</a>
                             @elseif(auth()->user()->hasrole('Secretary'))
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="/pwddashboard"
                                    class="text-sm text-gray-700 underline">Dashboard</a>
                             @elseif(auth()->user()->hasrole('minister'))
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="/minister/dashboard"
                                    class="text-sm text-gray-700 underline">Dashboard</a>
                            @elseif(auth()->user()->hasrole('nadra'))
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="/dashnadra"
                                    class="text-sm text-gray-700 underline">Dashboard</a>
                            @elseif(auth()->user()->hasrole('PAC'))
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                    href="{{ route('pacdashboard') }}"
                                    class="text-sm text-gray-700 underline">Dashboard</a>
                            @elseif(auth()->user()->hasrole('divisionaldirector'))
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                    href="{{ url('/filesentrydashboard') }}"
                                    class="text-sm text-gray-700 underline">Dashboard</a>
                            @elseif(auth()->user()->hasrole('vendor'))
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                    href="{{ url('/filesentrydashboard') }}"
                                    class="text-sm text-gray-700 underline">Dashboard</a>
                            @else(auth()->user()->hasrole('user'))
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                    href="{{ url('/dashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                            @endif

                        </li>
                    @else
                        <li class="nav-item mx-0 mx-lg-1"><a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                href="{{ route('login') }}" class="text-sm text-gray-700 underline">Login</a></li>

                        @if (Route::has('register'))
                            <li class="nav-item mx-0 mx-lg-1"><a
                                    class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"
                                    href="{{ route('register') }}"
                                    class="ml-4 text-sm text-gray-700 underline">Register</a></li>
                            <li class="nav-item mx-0 mx-lg-1"><a
                                    class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href=""
                                    onclick="window.open('/PWD%20Services%20(Web%20User%20Flow).pdf', '_blank')"class="ml-4 text-sm text-gray-700 underline">Instructions</a>
                            </li>
                        @endif
                    @endauth


                @endif
            </ul>
        </div>
    </div>
</nav>

<body style="margin-top: 130px;overflow-x:hidden;">
    <div class="row">
        <div class="col-md-1"></div>
        <div class="col-md-5" style="margin-top:100px;">
            <a href="https://dpmis.punjab.gov.pk/register">
                <p style="color:#6286c2;font-weight:500;"><u>https://dpmis.punjab.gov.pk/register</u></p>
            </a>
            <a href="https://play.google.com/store/apps/details?id=pk.gov.pitb.pwd">
                <p style="color:#6286c2;margin-top:20px;font-weight:500;"><u>Android App may be download from Google
                        Play Store</u></p>
            </a>
            <p style="margin-top:20px;font-weight:bold;">Please watch videos</p>
            <p style="margin-top:20px;">New registration</p>
            <div class="row" style="margin-top:10px;">
                <div class="col-md-1"></div>
                <div class="col-md-4">
                    <p>1) <a href="https://vimeo.com/738886688"
                            style="color:#6286c2; margin-top:20px; text-decoration: underline;font-weight:500;">From
                            Web</a></p>
                </div>
                <div class="col-md-5">
                    <p>2) <a href="https://vimeo.com/manage/videos/832556327"
                            style="color:#6286c2; margin-top:20px; text-decoration: underline;font-weight:500;">From
                            Android App</a></p>
                </div>
            </div>
            <p style="margin-top:20px;">For data update from Android App</p>
            <div class="row" style="margin-top:10px;">
                <div class="col-md-4">
                    <a href="https://vimeo.com/manage/videos/884733795"
                        style="color:#6286c2; margin-top:20px; text-decoration: underline;font-weight:500;">Personal
                        Info</a>
                </div>
                <div class="col-md-4">
                    <a href="https://vimeo.com/manage/videos/884733199"
                        style="color:#6286c2; margin-top:20px; text-decoration: underline;font-weight:500;">Medical
                        Info</a>
                </div>
            </div>
            <div class="row" style="margin-top:10px;">
                <div class="col-md-4">
                    <a href="https://vimeo.com/manage/videos/884732086"
                        style="color:#6286c2; margin-top:20px; text-decoration: underline;font-weight:500;">Educational
                        Info</a>
                </div>
                <div class="col-md-4">
                    <a href="https://vimeo.com/manage/videos/884732732/2dcd20cb3c"
                        style="color:#6286c2; margin-top:20px; text-decoration: underline;font-weight:500;">Job
                        Info</a>
                </div>
            </div>
            <p style="margin-top:20px;">Please submit complaint, if you are facing issue for login</p>
            <div class="row">
                <div class="col-md-12">
                    <a href="https://vimeo.com/899460473"
                        style="color:#6286c2; margin-top:20px; text-decoration: underline;font-weight:500;">For
                        Complaint Submission</a>
                </div>
            </div>
            <p style="margin-top:20px;">After application submission,PWD can see tracking bar<br>for progress of
                application.</p>
            <div class="row p-0 m- 0">
                <div class="col-md-12 p-0 m-0">
                    <img src="{!! asset('images/tracking.jpeg') !!}" alt="Tracking Bar of User Application"
                        style="margin-top:10px;width:1000px !important;padding:0;">

                </div>
            </div>

        </div>
        <div class="col-md-6">

            <x-guest-layout>
                <x-jet-authentication-card>

                    <x-slot name="logo">
                        <x-jet-authentication-card-logo class="" />
                    </x-slot>

                    <x-jet-validation-errors class="mb-4" />

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="row main-row">
                            <x-jet-label style="padding-right: 3px;" for="name" value="{{ __('Name') }}" />
                            <x-jet-label
                                style="text-align: right; font-family: Jameel Noori Nastaleeq Regular; font-weight: bold"
                                for="name" value="{{ __('(نام)') }}" />

                            <x-jet-input id="name" placeholder="Please enter your Name"
                                class="block mt-1 w-full" type="text" name="name" :value="old('name')" required
                                autofocus autocomplete="name" />
                        </div>

                        <div class="row mt-3 main-row">
                            <x-jet-label style="padding-right: 3px;" for="email" value="{{ __('Email') }}" />
                            <x-jet-label
                                style="text-align: right; font-family: Jameel Noori Nastaleeq Regular; font-weight: bold"
                                for="email" value="{{ __('(اى میل)') }}" />
                            <x-jet-input id="email" placeholder="Please enter email abc@def.com"
                                class="block mt-1 w-full" type="email" name="email" :value="old('email')" />
                        </div>
                        <div class="mt-3">
                            <x-jet-label style="padding-right: 3px;"
                                value="{{ __('Select the option which you want to register with') }}" />
                            <x-jet-label
                                style="text-align: right; font-family: Jameel Noori Nastaleeq Regular; font-weight: bold"
                                value="{{ __('(کسی ایک کا انتخاب کریں)') }}" />

                            <select class="form-control" id="optr" name="optr">
                                <option value="">Select the option which you want to Register with</option>
                                <option value="optrcnic">CNIC/B-Form</option>
                                <option value="optrcrms">CRMS</option>
                                <option value="optrboth">Both</option>
                            </select>
                            <small style="align-content: center;">Only selected options will be enabled</small>
                        </div>
                        <div class="row mt-3 main-row">
                            <x-jet-label style="padding-right: 5px;" value="{{ __('CNIC/B-Form') }}" />
                            <x-jet-label
                                style="text-align: right; font-family: Jameel Noori Nastaleeq Regular; font-weight: bold;"
                                value="{{ __('(سی این آئی سی / بےفارم)') }}" />
                            <!-- <x-jet-input class="block mt-1 w-full" maxlength="13"   placeholder="Please enter without space/dash XXXXXXXXXXXXX"  type="text" name="cnic" :value="old('cnic')" required /> -->
                            <x-jet-input class="block mt-1 w-full" maxlength="13"
                                data-inputmask="'mask': '9999999999999'"
                                placeholder="Please enter your CNIC without dashes" type="text" id="cnic"
                                name="cnic" :value="old('cnic')" required />
                        </div>
                        <div class="row mt-3 main-row">
                            <x-jet-label style="padding-right: 5px;"
                                value="{{ __('CRMS(Birth-Certificate No)') }}" />
                            <x-jet-label
                                style="text-align: right; font-family: Jameel Noori Nastaleeq Regular; font-weight: bold;"
                                value="{{ __('(پیدائش سرٹیفکیٹ)') }}" />
                            <!-- <x-jet-input class="block mt-1 w-full" maxlength="13"   placeholder="Please enter without space/dash XXXXXXXXXXXXX"  type="text" name="cnic" :value="old('cnic')" required /> -->
                            <x-jet-input class="block mt-1 w-full" placeholder="Please enter your CRMS without dashes"
                                maxlength="14" type="text" id="crms" name="crms" :value="old('crms')"
                                required />
                        </div>
                        <div class="row mt-3 main-row">
                            <x-jet-label style="padding-right: 5px;" value="{{ __('Phone no') }}" />
                            <x-jet-label
                                style="text-align: right; font-family: Jameel Noori Nastaleeq Regular; font-weight: bold;"
                                value="{{ __('(فون نمبر)') }}" />
                            <!-- <x-jet-input class="block mt-1 w-full" maxlength="11"  pattern="[0-9]{11}" placeholder="Please enter without space/dash 01234445678"  type="text" name="phoneno" :value="old('phoneno')" required /> -->

                            <x-jet-input class="block mt-1 w-full" maxlength="11"
                                data-inputmask="'mask': '99999999999'"
                                placeholder="Enter your Phone # without dashes like 0300111111." type="text"
                                name="phoneno" :value="old('phoneno')" required />
                            <small class="form-text text-muted">Please Enter Your Active Phone no. </small>

                        </div>

                        <div class="mt-3">
                            <x-jet-label style="padding-right: 5px;"
                                value="{{ __('Enter Province of Medical Board (For Check-up)') }}" />
                            <x-jet-label
                                style="text-align: right; font-family: Jameel Noori Nastaleeq Regular; font-weight: bold;"
                                value="{{ __('میڈیکل بورڈ کے لیے اپنا صوبہ منتخب کریں') }}" />

                            {{-- <label for="aprovince" class="required">Enter Province of Medical Board(For Check-up)</label> --}}
                            <select class="form-control" id="province" name="province">
                                <option value="">Select Province First</option>
                                @foreach (App\Models\Province::all() as $key => $value)
                                    @if ($value->id == '1')
                                        <option value="{{ $value->id }}">{{ $value->name }}</option>
                                    @endif
                                @endforeach
                            </select>
                            {{-- <x-jet-input id="district" class="block mt-1 w-full" type="text" name="district" :value="old('district')" autocomplete="district" /> --}}
                        </div>
                        <!-- division  -->
                        <div class="mt-3">
                            <x-jet-label style="padding-right: 5px;"
                                value="{{ __('Enter Division of Medical Board (For Check-up) ') }}" />
                            <x-jet-label
                                style="text-align: right; font-family: Jameel Noori Nastaleeq Regular; font-weight: bold;"
                                value="{{ __('میڈیکل بورڈ کے لیے اپنا ڈویژن منتخب کریں') }}" />
                            <select class="form-control" id="division" name="division">
                            </select>
                        </div>
                        <!-- end division -->
                        <div class="mt-3">
                            <x-jet-label style="padding-right: 5px;"
                                value="{{ __('Enter District of Medical Board (For Check-up)') }}" />
                            <x-jet-label
                                style="text-align: right; font-family: Jameel Noori Nastaleeq Regular; font-weight: bold;"
                                value="{{ __('میڈیکل بورڈ کے لیے اپنا ضلع منتخب کریں') }}" />
                            {{-- <label for="adistrict" class="required">Enter District of Medical Board(For Check-up)</label> --}}
                            <select class="form-control" id="district" name="district">
                            </select>
                            </select>
                            {{-- <x-jet-input id="board" class="block mt-1 w-full" type="text" name="board" :value="old('board')" autocomplete="board" /> --}}
                        </div>
                        {{-- <x-jet-input id="board" class="block mt-1 w-full" type="hidden" name="board" :value="old('board')" autocomplete="board"  />  --}}
                        <div class="mt-3">
                            <x-jet-label style="padding-right: 5px;"
                                value="{{ __('Enter Name of Medical Board (For Check-up)') }}" />
                            <x-jet-label
                                style="text-align: right; font-family: Jameel Noori Nastaleeq Regular; font-weight: bold;"
                                value="{{ __('میڈیکل بورڈ کے لیے نام منتخب کریں') }}" />
                            {{-- <label for="aboard" class="required">Enter Name of Medical Board(For Check-up) </label> --}}
                            <select class="form-control" id="board" name="board">
                            </select>
                            {{-- <x-jet-input id="board" class="block mt-1 w-full" type="text" name="board" :value="old('board')" autocomplete="board" /> --}}
                        </div>

                        <div class="row mt-3 main-row">
                            <x-jet-label style="padding-right: 5px;" for="password" value="{{ __('Password') }}" />
                            <x-jet-label
                                style="text-align: right; font-family: Jameel Noori Nastaleeq Regular; font-weight: bold;"
                                for="password" value="{{ __('(پاس ورڈ)') }}" />

                            <x-jet-input id="password" class="block mt-1 w-full" type="password" name="password"
                                required autocomplete="new-password" />
                        </div>

                        <div class="row mt-3 main-row">
                            <x-jet-label style="padding-right: 5px;" for="password_confirmation"
                                value="{{ __('Confirm Password') }}" />
                            <x-jet-label
                                style="text-align: right; font-family: Jameel Noori Nastaleeq Regular; font-weight: bold;"
                                for="password_confirmation" value="{{ __('(پاس ورڈ کی تصدیق کریں)') }}" />
                            <x-jet-input id="password_confirmation" class="block mt-1 w-full" type="password"
                                name="password_confirmation" required autocomplete="new-password" />
                        </div>


                        {{-- captcha --}}
                        <style>
                            .captcha-container {
                                margin-top: 1.5rem;
                                text-align: center;
                                display: flex;
                                flex-direction: column;
                                align-items: center;
                                gap: 0.75rem;
                            }

                            .captcha-image-container {
                                display: flex;
                                align-items: center;
                                justify-content: center;
                                gap: 1rem;
                                position: relative;
                            }

                            .captcha-container img {
                                border: 1px solid #ccc;
                                border-radius: 0.5rem;
                                max-width: 200px;
                                /* Increased size of CAPTCHA image */
                                height: auto;
                            }

                            .captcha-container button {
                                padding: 0.5rem 1rem;
                                background: #23aab5;
                                color: white;
                                border: none;
                                border-radius: 0.25rem;
                                cursor: pointer;
                                transition: background 0.2s ease;
                                font-size: 1rem;
                                position: absolute;
                                right: -50px;
                                /* Moves button to the right side of the image */
                                top: 50%;
                                transform: translateY(-50%);
                            }

                            .captcha-container button:hover {
                                background: #237890;
                            }

                            .captcha-input {
                                width: 100%;
                                max-width: 200px;
                                padding: 0.5rem;
                                border: 1px solid #ccc;
                                border-radius: 0.25rem;
                                font-size: 1rem;
                                text-align: center;
                            }

                            .captcha-input.error {
                                border-color: #dc3545;
                            }

                            .captcha-error {
                                color: #dc3545;
                                font-size: 0.875rem;
                                margin-top: 0.25rem;
                            }

                            @media (max-width: 576px) {
                                .captcha-container img {
                                    max-width: 150px;
                                    /* Slightly smaller on mobile */
                                }

                                .captcha-container button {
                                    right: -35px;
                                    /* Adjust button position for smaller screens */
                                    padding: 0.4rem 0.8rem;
                                    font-size: 0.9rem;
                                }

                                .captcha-input {
                                    max-width: 180px;
                                }
                            }
                        </style>

                        <div class="form-group captcha-container">
                            <div class="captcha-image-container">
                                <img src="{{ route('captcha.generate') }}?t={{ time() }}" id="captcha-image"
                                    alt="CAPTCHA">
                                <button type="button"
                                    onclick="document.getElementById('captcha-image').src = '{{ route('captcha.generate') }}?t=' + Date.now()">↻</button>
                            </div>
                            <input type="text" name="captcha"
                                class="captcha-input @error('captcha') error @enderror" placeholder="Enter CAPTCHA"
                                required>
                            @error('captcha')
                                <span class="captcha-error">{{ $message }}</span>
                            @enderror
                        </div>

                        <input type="hidden" name="roles" value="user">
                        <div class="col-md-12">
                            <div class="row mt-3">
                                <div class="col-md-6" style="margin-left:-10px;">
                                    <x-jet-label for="password_confirmation" value="{{ __('Instruction') }}" />
                                    <audio controls style="width: 220px; height: 40px; margin-right:auto;"
                                        class="mb-2">
                                        <source src="{{ asset('assets/audio/register.mp3') }}" type="audio/mp3">
                                        Your browser does not support the audio element.
                                    </audio>
                                </div>
                                <div class="col-md-6">
                                    <div class="col-md-12">
                                        <x-jet-button class="ml-4">
                                            {{ __('Register') }}
                                        </x-jet-button>
                                    </div>
                                    <div style="margin-left:30px; margin-top:10px;">
                                        <a class="underline text-sm text-gray-600 hover:text-gray-900"
                                            href="{{ route('login') }}">
                                            {{ __('Already registered?') }}
                                        </a>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </form>
                </x-jet-authentication-card>
            </x-guest-layout>
        </div>
    </div>


    <!-- ======================================================== -->
    <!-- DAB AND TAB LOCATION OR ADDRESS (Dropdowns) Section      -->
    <!-- ======================================================== -->
    @php
        if (empty($dabHospitals) || empty($tabHospitals)) {
            $registerController = app(\App\Http\Controllers\Auth\RegisterController::class);
            $dabHospitals = !empty($dabHospitals) ? $dabHospitals : $registerController->getDabHospitals();
            $tabHospitals = !empty($tabHospitals) ? $tabHospitals : $registerController->getTabHospitals();
        }
    @endphp

    <div class="container my-5 p-4" style="background: #ffffff; border: 1px solid #cbd5e1; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.08);">
        <!-- Top Heading -->
        <div class="text-center mb-4 pb-3" style="border-bottom: 2px solid #e2e8f0;">
            <h3 class="font-weight-bold" style="color: #0f172a; font-size: 26px; text-transform: uppercase; letter-spacing: 0.5px;">
                <i class="fas fa-map-marked-alt text-primary mr-2"></i>
                DAB AND TAB LOCATION OR ADDRESS
            </h3>
            <h5 style="font-family: Jameel Noori Nastaleeq Regular; font-size: 22px; color: #475569; margin-top: 4px;">
                (ڈسٹرکٹ اور تحصیل اسسمنٹ بورڈز / ہسپتالوں کی لوکیشن اور ایڈریس)
            </h5>
            <p class="text-muted small mb-0">Select your DAB (District) or TAB (Tehsil) hospital below and click the button to view its Google Maps location.</p>
        </div>

        <div class="row justify-content-center">
            <!-- DAB Dropdown (District Assessment Boards) -->
            <div class="col-md-6 mb-3">
                <div class="p-3 h-100" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px;">
                    <div class="d-flex align-items-center mb-2">
                        <span class="badge badge-primary mr-2 px-2 py-1" style="font-size: 13px;">DAB</span>
                        <h5 class="font-weight-bold mb-0" style="color: #1e293b; font-size: 16px;">
                            District Assessment Board (DAB)
                        </h5>
                    </div>
                    <label for="dabSelect" class="text-muted small mb-1 font-weight-bold">Select DAB Hospital / District Board:</label>
                    <select id="dabSelect" class="form-control mb-3" style="height: 44px; font-size: 14px; border-radius: 6px;">
                        <option value="">-- Select DAB Hospital ({{ count($dabHospitals) }}) --</option>
                        @foreach ($dabHospitals as $h)
                            <option value="{{ $h['link'] }}">
                                {{ $h['name'] }}
                            </option>
                        @endforeach
                    </select>

                    <a href="#" id="dabMapBtn" target="_blank" class="btn btn-success btn-block font-weight-bold py-2 disabled" style="border-radius: 6px; font-size: 14px; pointer-events: none; opacity: 0.6; background-color: #16a34a; border-color: #16a34a;">
                        <i class="fas fa-directions mr-1"></i> View DAB Location on Google Map
                    </a>
                </div>
            </div>

            <!-- TAB Dropdown (Tehsil Assessment Boards) -->
            <div class="col-md-6 mb-3">
                <div class="p-3 h-100" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px;">
                    <div class="d-flex align-items-center mb-2">
                        <span class="badge badge-info mr-2 px-2 py-1" style="font-size: 13px;">TAB</span>
                        <h5 class="font-weight-bold mb-0" style="color: #1e293b; font-size: 16px;">
                            Tehsil Assessment Board (TAB)
                        </h5>
                    </div>
                    <label for="tabSelect" class="text-muted small mb-1 font-weight-bold">Select TAB Hospital / Tehsil Board:</label>
                    <select id="tabSelect" class="form-control mb-3" style="height: 44px; font-size: 14px; border-radius: 6px;">
                        <option value="">-- Select TAB Hospital ({{ count($tabHospitals) }}) --</option>
                        @foreach ($tabHospitals as $h)
                            <option value="{{ $h['link'] }}">
                                {{ $h['name'] }}
                            </option>
                        @endforeach
                    </select>

                    <a href="#" id="tabMapBtn" target="_blank" class="btn btn-info btn-block font-weight-bold py-2 text-white disabled" style="border-radius: 6px; font-size: 14px; pointer-events: none; opacity: 0.6;">
                        <i class="fas fa-directions mr-1"></i> View TAB Location on Google Map
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Dropdowns Interactive JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var dabSelect = document.getElementById('dabSelect');
            var dabBtn = document.getElementById('dabMapBtn');
            var tabSelect = document.getElementById('tabSelect');
            var tabBtn = document.getElementById('tabMapBtn');

            if (dabSelect && dabBtn) {
                dabSelect.addEventListener('change', function () {
                    var mapUrl = this.value;
                    if (mapUrl) {
                        dabBtn.href = mapUrl;
                        dabBtn.classList.remove('disabled');
                        dabBtn.style.pointerEvents = 'auto';
                        dabBtn.style.opacity = '1';
                    } else {
                        dabBtn.href = '#';
                        dabBtn.classList.add('disabled');
                        dabBtn.style.pointerEvents = 'none';
                        dabBtn.style.opacity = '0.6';
                    }
                });
            }

            if (tabSelect && tabBtn) {
                tabSelect.addEventListener('change', function () {
                    var mapUrl = this.value;
                    if (mapUrl) {
                        tabBtn.href = mapUrl;
                        tabBtn.classList.remove('disabled');
                        tabBtn.style.pointerEvents = 'auto';
                        tabBtn.style.opacity = '1';
                    } else {
                        tabBtn.href = '#';
                        tabBtn.classList.add('disabled');
                        tabBtn.style.pointerEvents = 'none';
                        tabBtn.style.opacity = '0.6';
                    }
                });
            }
        });
    </script>


{{-- Script for province dropdown --}}

<!-- <script>
    $(document).ready(function() {
        $('#province').on('change', function() {
            var province_id = this.value;

            $("#district").html('');
            $.ajax({
                url: "{{ url('get-bdistrict-by-province') }}",
                type: "POST",
                data: {
                    province_id: province_id,
                    _token: '{{ csrf_token() }}'
                },
                dataType: 'json',
                success: function(result) {
                    $('#district').html('<option value="">Select District</option>');
                    $.each(result.bdistricts, function(key, value) {
                        $("#district").append('<option value="' + value.id + '">' +
                            value.name + '</option>');
                    });
                    $('#board').html('<option value="">Select Medical Board</option>');
                }
            });
        });
        $('#district').on('change', function() {
            var bdistrict_id = this.value;
            $("#board").html('');
            $.ajax({
                url: "{{ url('get-mboard-by-bdistrict') }}",
                type: "POST",
                data: {
                    bdistrict_id: bdistrict_id,
                    _token: '{{ csrf_token() }}'
                },
                dataType: 'json',
                success: function(result) {
                    $('#board').html('<option value="">Select Medical Board</option>');
                    $.each(result.mboards, function(key, value) {
                        $("#board").append('<option value="' + value.id + '">' +
                            value.name + '</option>');
                    });
                }
            });
        });
    });
</script> -->


<!-- u -->
{{-- Script for province dropdown --}}
<script>
    $('#optr').on('change', function(e) {
        // get the selected value
        let val = $(this).val();

        // if selected value is 'yes' enable #travelcosts input
        // else, disable it
        $('#cnic').attr('disabled', (val == 'optrcrms'));
        $('#crms').attr('disabled', (val == 'optrcnic'));


    });
</script>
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

                url: "{{ url('get-bdistricts-by-divisions') }}",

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

        $('#district').on('change', function() {

            var bdistrict_id = this.value;

            $("#board").html('');

            $.ajax({

                url: "{{ url('get-mboard-by-bdistrict') }}",

                type: "POST",

                data: {

                    bdistrict_id: bdistrict_id,

                    _token: '{{ csrf_token() }}'

                },

                dataType: 'json',

                success: function(result) {

                    $('#board').html('<option value="">Select Medical Board</option>');

                    $.each(result.mboards, function(key, value) {

                        $("#board").append('<option value="' + value.id + '">' +

                            value.name + '</option>');

                    });

                }

            });

        });

    });
</script>

{{-- for CNIC Validation --}}

<script src="https://s3-us-west-2.amazonaws.com/s.cdpn.io/3/jquery.inputmask.bundle.js"></script>

<script>
    $(":input").inputmask();
</script>
<!-- u -->
