<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADWC</title>
    
    <!-- External Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    
    <!-- Custom Stylesheet -->
    <link rel="stylesheet" href="{{ asset('css/custom-styles.css') }}">

    
    
    <!-- Inline Styles for Navbar -->
    <style>
        .navbar-custom {
            background-color: #388087;
            color: white;
            padding: 0.5% 1%;
        }
        .navbar-brand {
            font-size: 2em;
            font-weight: bold;
        }
        .navbar img {
            width: 70px;
        }
        .logout-button .btn, .login-btn {
            font-size: 0.9em;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom">
    <img class="img-fluid" src="https://adwc.punjab.gov.pk/images/wheelchair_logo.png" alt="" style="width:75px; padding:0.6%">
    <a class="navbar-brand" href="/" style="color:white">ADWC</a>

    <button class="navbar-toggler border-0" type="button" data-toggle="collapse" data-target="#navigation">
        <i id="menuIcon" class="fas fa-bars h4" style="color: white;" onclick="toggleMenuIcon()"></i>
    </button>

    <div class="collapse navbar-collapse text-center" id="navigation">
        <ul class="navbar-nav mx-auto align-items-center">
            <!-- Navbar links -->
        </ul>
        
        @auth
        <div class="logout-button">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <a class="btn btn-sm btn" style="background-color:#388098; color:white; border: 1px solid white"
                   onmouseover="this.style.backgroundColor='#388098'; this.style.color='#388098';"
                   onmouseout="this.style.backgroundColor='#388098'; this.style.color='white';"
                   href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();">
                    {{ __('Logout') }}
                </a>
            </form>
        </div>
        @else
        <a href="/login" class="btn btn-sm btn" style="background-color:#388098; color:white; border: 1px solid white"
           onmouseover="this.style.backgroundColor='#388098'; this.style.color='#388098';"
           onmouseout="this.style.backgroundColor='#3880'; this.style.color='white';">
            Login
        </a>
        @endauth
    </div>
</nav>

@yield('content')

<!-- Optional JavaScript; jQuery and Bootstrap Bundle with Popper -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</ body>
</html>