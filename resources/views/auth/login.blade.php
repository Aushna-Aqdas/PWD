<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="css/styles.css" rel="stylesheet" />
    <style>
        @media only screen and (min-width: 576px) {
            .lrnav {
                margin-bottom: 20px;
            }
        }
    </style>
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());
        gtag('config', 'G-MEJMNHHFKH');
    </script>
</head>

<body style="margin-top: 130px; background-color: #6286C2;">
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
    <!-- Advertisement Modal -->
    <!-- <div class="modal fade" id="adModal" tabindex="-1" role="dialog" aria-labelledby="adModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="adModalLabel" style="font-weight: 700">
                        <div style="text-align: center;">Download the PWD Services APP.</div>
                        <div> سروس ایپ ڈاؤن لوڈ کریں PWD</div>
                        <div style="margin-top: 3px;">
                            <a href="https://play.google.com/store/apps/details?id=pk.gov.pitb.pwd&pcampaignid=web_share"
                                target="_blank" class="btn btn-primary">Click here to Download</a>
                        </div>
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <img src="https://dpmis.punjab.gov.pk/frontside/app_advertisement.jpg" alt="Advertisement"
                        style="width: 100%; height: auto;">
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div> -->

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg bg-secondary text-uppercase text-sm-left fixed-top lrnav" id="mainNav">
        <div class="container">
            <a class="navbar-brand js-scroll-trigger" href="/"><i class=""></i>{{ "__PWD's" }}</a>
            <button class="navbar-toggler navbar-toggler-right text-uppercase font-weight-bold bg-primary text-white rounded" type="button" data-toggle="collapse" data-target="#navbarResponsive">
                <i class="fas fa-bars"></i>
            </button>
            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav ml-auto">
                    @if (Route::has('login'))
                        @auth
                            <li class="nav-item mx-0 mx-lg-1">
                                @if (auth()->user()->hasRole('Admin'))
                                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/admindashboard') }}">Dashboard</a>
                                @elseif(auth()->user()->hasRole('FocalPerson'))
                                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/focalperson/dashboard') }}">Dashboard</a>
                                @elseif(auth()->user()->hasRole('QA role'))
                                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/vendordashboard') }}">Dashboard</a>
                                @elseif(auth()->user()->hasRole('Medical Board'))
                                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/MBdashboard') }}">Dashboard</a>
                                @elseif(auth()->user()->hasRole('Assessment Board'))
                                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/abdashboard') }}">Dashboard</a>
                                @elseif(auth()->user()->hasRole('DD'))
                                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/dddashboard') }}">Dashboard</a>
                                @elseif(auth()->user()->hasRole('AMIS'))
                                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/amisdashboard') }}">Dashboard</a>
                                @elseif(auth()->user()->hasRole('DO Welfare'))
                                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ route('abdashboard') }}">Dashboard</a>
                                @elseif(auth()->user()->hasRole('tevta'))
                                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/DSdashboard') }}">Dashboard</a>
                                @elseif(auth()->user()->hasRole('Vocational Trainer'))
                                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ route('abdashboard') }}">Dashboard</a>
                                @elseif(auth()->user()->hasRole('MS DHQ'))
                                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ route('abdashboard') }}">Dashboard</a>
                                @elseif(auth()->user()->hasRole('Drtc Swo'))
                                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/DSdashboard') }}">Dashboard</a>
                                @elseif(auth()->user()->hasRole('consultantdoc'))
                                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/DSdashboard') }}">Dashboard</a>
                                @elseif(auth()->user()->hasRole('Directorpcrdp'))
                                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="/pwddashboard">Dashboard</a>
                                @elseif(auth()->user()->hasRole('Secretary'))
                                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="/pwddashboard">Dashboard</a>
                                @elseif(auth()->user()->hasRole('minister'))
                                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="/minister/dashboard">Dashboard</a>
                                @elseif(auth()->user()->hasRole('nadra'))
                                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="/dashnadra">Dashboard</a>
                                @elseif(auth()->user()->hasRole('PAC'))
                                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ route('pacdashboard') }}">Dashboard</a>
                                @elseif(auth()->user()->hasRole('vendor'))
                                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/filesentrydashboard') }}">Dashboard</a>
                                @elseif(auth()->user()->hasRole('SED'))
                                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/sed1-dashboard1') }}">Dashboard</a>
                                @elseif(auth()->user()->hasRole('SDC'))
                                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/pwd-dashboard') }}">Dashboard</a>
                                @elseif(auth()->user()->hasRole('SEDverifier'))
                                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ route('sed.verifier.dashboard') }}">Dashboard</a>
                                @else
                                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/dashboard') }}">Dashboard</a>
                                @endif
                            </li>
                        @else
                            <li class="nav-item mx-0 mx-lg-1">
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ route('login') }}">Login</a>
                            </li>
                            @if (Route::has('register'))
                                <li class="nav-item mx-0 mx-lg-1">
                                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ route('register') }}">Register</a>
                                </li>
                            @endif
                            <li class="nav-item mx-0 mx-lg-1">
                                <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="" onclick="window.open('/PWD%20Services%20(Web%20User%20Flow).pdf', '_blank')">Instructions</a>
                            </li>
                        @endauth
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <!-- Login Form -->
    <x-guest-layout>
        <x-jet-authentication-card>
            <x-slot name="logo"></x-slot>

            <x-jet-validation-errors class="mb-4" />

            @if (session('status'))
                <div class="mb-4 font-medium text-sm text-green-600">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div>
                    <x-jet-label value="{{ __('Email/CNIC/CRMS/B-FORM') }}" />
                    <x-jet-label style="text-align: right; font-family: Jameel Noori Nastaleeq Regular; font-weight: bold" value="{{ __('(بے فارم/ای میل/س این آئی سی/سی آر ایم ایس)') }}" />
                    <input id="login" style="color: black; font-family: Jameel Noori Nastaleeq Regular;"
                        class="block mt-1 w-full form-control"
                        type="text" name="login" value="{{ old('cnic') ?: old('email') }}" required autofocus />
                </div>

                <div class="mt-4">
                    <x-jet-label for="password" value="{{ __('Password') }}" />
                    <x-jet-label style="text-align: right; font-family: Jameel Noori Nastaleeq Regular; font-weight: bold" for="password" value="{{ __('(پاس ورڈ)') }}" />
                    <x-jet-input style="color: black" id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="current-password" />
                </div>

                <div class="flex items-center justify-end mt-4">
                    @if (Route::has('password.request'))
                        <a class="underline text-sm text-gray-600 hover:text-gray-900" href="/news">
                            {{ __('Forgot your password?') }}
                        </a>
                    @endif
                    <x-jet-button class="ml-4">
                        {{ __('Login') }}
                    </x-jet-button>
                </div>

                <div class="flex items-center justify-between mt-2">
                    <div class="flex flex-col">
                        <x-jet-label for="password" value="{{ __('Instruction') }}" />
                        <audio controls style="width: 220px; height:40px;" class="mb-2">
                            <source src="{{ asset('assets/audio/login.mp3') }}" type="audio/mp3">
                            Your browser does not support the audio element.
                        </audio>
                    </div>
                    <a class="text-sm text-white-600 btn btn-danger hover:text-grey-900 mt-3" href="/OpenComplaint">
                        {{ __('Facing Issue In Login') }}
                    </a>
                </div>
            </form>
        </x-jet-authentication-card>
    </x-guest-layout>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <script>
        $(document).ready(function() {
            if (sessionStorage.getItem('adModalShown') !== 'true') {
                $('#adModal').modal('show');
                sessionStorage.setItem('adModalShown', 'true');
            }
        });
    </script>
</body>

</html>