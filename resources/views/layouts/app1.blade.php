<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', '') }}</title>
    <!-- Scripts -->
    <script src="{{ mix('js/app.js') }}" defer></script>
    <!-- Fonts -->
    <link rel="dns-prefetch" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Raleway:300,400,600" rel="stylesheet" type="text/css">
    <!-- Styles -->
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', 'G-MEJMNHHFKH');
    </script>
    <style>
        /* Custom navbar styles */
        .navbar {
            background-color: #0E3E65;
        }
        .navbar-brand {
            font-weight: bold;
            color: white;
        }
        .navbar-nav .nav-link {
            color: #fff; /* Link color */
            transition: color 0.3s;
        }
        .navbar-nav .nav-link:hover {
            color: #e2e6ea; /* Link color on hover */
        }
        .navbar-toggler {
            border-color: #fff; /* Toggler border color */
        }
        .navbar-toggler-icon {
            background-image: none; /* Remove default icon */
        }
        .navbar-toggler::after {
            content: "\f0c9"; /* FontAwesome hamburger icon */
            font-family: "Font Awesome 5 Free";
            font-weight: 900;
            font-size: 1.25rem; /* Adjust icon size */
            color: #fff; /* Icon color */
        }
        .dropdown-menu {
            background-color: #007bff; /* Dropdown background color */
            border: none;
        }
        .dropdown-item {
            color: #fff; /* Dropdown item color */
        }
        .dropdown-item:hover {
            background-color: #0056b3; /* Background color on hover */
            color: #fff; /* Text color on hover */
        }
        .btn {
            border-radius: 0.25rem; /* Button border radius */
        }
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #004085;
        }
        .container {
            padding: 0 15px; /* Container padding */
        }
        /* Pie chart styles */
        /* Center the chart container */
        .chart-container {
            position: relative;
            width: 80%; /* Adjust width as needed */
            max-width: 600px; /* Max width to prevent it from getting too large */
            height: 400px; /* Set height for the chart */
            margin: 0 auto; /* Horizontally center the container */
            padding: 20px; 
        }
        .nav-link {
    font-weight: bold; /* Makes the text bold */
}
    </style>
</head>
<body>
<div id="app">
    @if (Route::has('login'))    
        @auth
            @if(auth()->user()->hasrole('Admin'))
                <nav class="navbar navbar-expand-md navbar-light navbar-laravel">
                    <div class="container">
                        @php
                            $isMaryam = auth()->check() && (
                                stripos(auth()->user()->email, 'maryam') !== false ||
                                auth()->user()->email === 'admin@pwd.local' ||
                                stripos(auth()->user()->name, 'maryam') !== false
                            );
                        @endphp
                        <a class="navbar-brand" style="color: white;" href="{{ $isMaryam ? route('admin.new.dashboard') : url('admindashboard') }}">
                           PWD'S Dashboard
                        </a>
                        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                            <span class="navbar-toggler-icon"></span>
                        </button>
        
                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <!-- Left Side Of Navbar -->
                            <ul class="navbar-nav mr-auto"></ul>

                            <!-- Right Side Of Navbar -->
                            <ul class="navbar-nav ml-auto">
    <!-- Authentication Links -->
    @guest
        <li><a class="nav-link"  style="color: white;" href="{{ route('login') }}">{{ __('Login') }}</a></li>
        <li><a class="nav-link"  style="color: white;" href="{{ route('register') }}">{{ __('Register') }}</a></li>
    @else
        <li><a class="nav-link"  style="color: white;" href="{{ route('users.index') }}">Manage Users</a></li>
        <li><a class="nav-link"  style="color: white;" href="{{ route('roles.index') }}">Manage Role</a></li>
        
        <!-- Display user's name and logout link -->
        <li class="nav-item">
            <span class="nav-link"  style="color: white;">{{ Auth::user()->name }}</span>
        </li>
        <li class="nav-item">
            <a class="nav-link"  style="color: white;" href="{{ route('logout') }}"
               onclick="event.preventDefault();
                         document.getElementById('logout-form').submit();">
                {{ __('Logout') }}
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                @csrf
            </form>
        </li>
    @endguest
</ul>
                        </div>
                    </div>
                </nav>
            @elseif(auth()->user()->hasrole('serviceprovider'))
            
            @endif
        @endauth
    @endif

    <main class="py-4">
        <div class="container">
            @yield('content')

            <!-- Pie Chart Section -->
            <!-- <div class="chart-container">
                <canvas id="myPieChart"></canvas>
            </div> -->
            

        </div>
    </main>
</div>
</body>
</html>
