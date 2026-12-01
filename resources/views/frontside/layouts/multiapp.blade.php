<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="author" content="">
    <!-- Tell the browser to be responsive to screen width -->
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <title>Social Welfare Department</title>
    <link rel="shortcut icon" href="{{ asset('images/Logo png-01.png')}}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    {{-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous"> --}}
    <link rel="stylesheet" href="{{asset('css/Bootstrap.min.css')}}">
    <style>
        .bg-red, .bg-yellow, .bg-aqua, .bg-blue, .bg-light-blue, .bg-green, .bg-navy, .bg-teal, .bg-olive, .bg-lime, .bg-orange, .bg-fuchsia, .bg-purple, .bg-maroon, .bg-black, .bg-red-active, .bg-yellow-active, .bg-aqua-active, .bg-blue-active, .bg-light-blue-active, .bg-green-active, .bg-navy-active, .bg-teal-active, .bg-olive-active, .bg-lime-active, .bg-orange-active, .bg-fuchsia-active, .bg-purple-active, .bg-maroon-active, .bg-black-active, .callout.callout-danger, .callout.callout-warning, .callout.callout-info, .callout.callout-success, .alert-success, .alert-danger, .alert-error, .alert-warning, .alert-info, .label-danger, .label-info, .label-warning, .label-primary, .label-success, .modal-primary .modal-body, .modal-primary .modal-header, .modal-primary .modal-footer, .modal-warning .modal-body, .modal-warning .modal-header, .modal-warning .modal-footer, .modal-info .modal-body, .modal-info .modal-header, .modal-info .modal-footer, .modal-success .modal-body, .modal-success .modal-header, .modal-success .modal-footer, .modal-danger .modal-body, .modal-danger .modal-header, .modal-danger .modal-footer {
            color: #fff !important
        }

        .bg-gray {
            color: #000;
            background-color: #d2d6de !important
        }
        .bg-gray-light {
            background-color: #f7f7f7
        }
        .bg-black {
            background-color: #111 !important
        }
        .bg-red, .callout.callout-danger, .alert-danger, .alert-error, .label-danger, .modal-danger .modal-body {
            background-color: #dd4b39 !important
        }
        .bg-yellow, .callout.callout-warning, .alert-warning, .label-warning, .modal-warning .modal-body {
            background-color: #f39c12 !important
        }
        .bg-aqua, .callout.callout-info, .alert-info, .label-info, .modal-info .modal-body {
            background-color: #00c0ef !important
        }
        .bg-blue {
            background-color: #0073b7 !important
        }
        .bg-light-blue, .label-primary, .modal-primary .modal-body {
            background-color: #3c8dbc !important
        }
        .bg-green, .callout.callout-success, .alert-success, .label-success, .modal-success .modal-body {
            background-color: #009a71 !important
        }
        .bg-navy {
            background-color: #001f3f !important
        }
        .bg-teal {
            background-color: #39cccc !important
        }
        .bg-olive {
            background-color: #3d9970 !important
        }
        .bg-lime {
            background-color: #01ff70 !important
        }
        .bg-orange {
            background-color: #ff851b !important
        }
        .bg-fuchsia {
            background-color: #f012be !important
        }
        .bg-purple {
            background-color: #605ca8 !important
        }
        .bg-maroon {
            background-color: #d81b60 !important
        }
        .bg-gray-active {
            color: #000;
            background-color: #b5bbc8 !important
        }
        .bg-black-active {
            background-color: #000 !important
        }
        .bg-red-active, .modal-danger .modal-header, .modal-danger .modal-footer {
            background-color: #d33724 !important
        }
        .bg-yellow-active, .modal-warning .modal-header, .modal-warning .modal-footer {
            background-color: #db8b0b !important
        }
        .bg-aqua-active, .modal-info .modal-header, .modal-info .modal-footer {
            background-color: #00a7d0 !important
        }
        .bg-blue-active {
            background-color: #005384 !important
        }
        .bg-light-blue-active, .modal-primary .modal-header, .modal-primary .modal-footer {
            background-color: #357ca5 !important
        }
        .bg-green-active, .modal-success .modal-header, .modal-success .modal-footer {
            background-color: #009A71 !important
        }
        .bg-navy-active {
            background-color: #001a35 !important
        }
        .bg-teal-active {
            background-color: #30bbbb !important
        }
        .bg-olive-active {
            background-color: #368763 !important
        }
        .bg-lime-active {
            background-color: #00e765 !important
        }
        .bg-orange-active {
            background-color: #ff7701 !important
        }
        .bg-fuchsia-active {
            background-color: #db0ead !important
        }
        .bg-purple-active {
            background-color: #555299 !important
        }
        .bg-maroon-active {
            background-color: #ca195a !important
        }
        .login-box-body, .register-box-body {
            background: #efe;
            padding: 20px;
            border-top: 0;
            color: #666;
        }
        .login-logo, .register-logo {
            font-size: 35px;
            text-align: center;
            margin-bottom: 25px;
            font-weight: 300;
        }
        .login-box-msg, .register-box-msg {
            margin: 0;
            text-align: center;
            padding: 0 20px 20px 20px;
        }
        .pagination>li>a, .pagination>li>span {
            color: #009a71;
        }
        .pagination>.active>a, .pagination>.active>a:focus, .pagination>.active>a:hover, .pagination>.active>span, .pagination>.active>span:focus, .pagination>.active>span:hover{
            background-color: #009a71;
            border-color: #009a71;

        }
        .copy-right {
                padding: 0px;
        }
        .copy-right .col-md-6.text-left {
                margin-top: 10px;
        }
        .copyright{
            background: #fff;
            padding: 12px 15px 12px 15px;
            margin-top: 80px;
        }
        .copyright p{
            font-size: 14px;
            color: #000;
            margin: 0;
            font-weight: 400;
        }
        .footer .right-img{
            position: absolute;
            right: 0;
            bottom: 0;
        }
        .footer-logo-text{
            font-size: 14px;
            color: #fff;
            margin: 0;
            font-weight: 400;
        }
        @media(max-width:991px){
            .footer .right-img {
                background: #fff;
                text-align: center;
                position: relative;
            }
            .footer .right-img a{
                display: inline-block;
                position: absolute;
                right: 0;
                top: 0;
            }
            .copyright p{
                text-align: center;
            }
        }
        @media (max-width: 480px){
        .copyright {
                padding: 12px 0px 5px 0px;
            }
            .copyright p {
                font-size: 12px;
                text-align: center;
            }
        }
        .footer-heading {
            color: #009a71;
            text-align: left;
            text-transform: important;
        }
        .footer-ul {
            list-style: none;
            text-align: left;
            padding: 0px;
        }
        .footer-ul li {
            padding: 4px 0px;
            font-size: 16px;
        }
    </style>
    @yield('style')
</head>
<body style="background-color:#8da7fe" class="mb-4">

    <!-- Header Section -->
        <!-- Header Section -->
        <style>
            ul.dropdown-menu.user-dropdown {
                border-top-right-radius: 0;
                border-top-left-radius: 0;
                padding: 1px 0 0 0;
                border-top-width: 0;
                width: 250px;
                position: absolute;
                right: 0;
                left: auto;
            }
        
            ul.dropdown-menu.user-dropdown li.user-header {
                background: #009a71;
                color: white;
                text-align: center;
                padding: 20px;
            }
        
            ul.dropdown-menu.user-dropdown li.user-header img {
                border-radius: 50%;
                max-width: 100px;
                max-height: 100px;
                min-height: 100px;
            }
        
            ul.dropdown-menu.user-dropdown li.user-body {
                padding: 10px 0px;
            }
        
            ul.dropdown-menu.user-dropdown li.user-body a {
                padding: 10px 5px;
            }
        
            ul.dropdown-menu.user-dropdown li.user-body a:hover {
                background: #009a71;
                color: white;
                text-decoration: none;
            }
        
            .user-account-btn {
                margin-left: 10px;
                border: 1px solid #009a71;
                border-radius: 25px;
                padding: 10px 30px;
                color: #009a71 !important;
                transition: 0.3s;
            }
        
            .user-account-btn:hover {
                color: white !important;
                background-color: #009a71 !important;
            }
        
            img#nav-image {
                width: 20px;
                margin-right: 10px;
                border-radius: 20px;
                min-height: 20px;
                min-width: 20px;
            }
        
            ul.dropdown-menu.currency-switch-dropdown {
                max-height: 240px;
                overflow: auto;
            }
        
            .currency-switch-dropdown {
                max-height: 350px;
                overflow-y: auto;
                left: -137px !important;
                width: 232px !important;
                padding: 0 !important;
                background: #f0f8ff;
            }
        
            .navbar-static-height {
                height: 83px !important;
            }
        
            #navbar-logo {
                width: 100% !important;
                height: 80px !important;
                display: flex !important;
                justify-content: center !important;
                border-radius: 20px;
            }
        
            .navbar-margin-top {
        
                margin-top: 25px;
            }
        
            .btn-radius {
                border-radius: 0 !important;
                width: 120px;
            }
        
            .navbar-toggle {
                margin-top: 37px !important;
            }
        
            .navbar-toggler {
                background-color: black !important;
            }
        
            .icon-bar {
                color: white !important;
            }
        </style>
        <header id="header" class="main-header"
            style="border-top: 1px solid #009a71;border-bottom: 1px solid #efefef;box-shadow: 0px 0px 2px 2px #efefef;background-color:white;">
            <nav class="navbar navbar-expand-lg">
                <a class="navbar-brand" href="{{ url('/') }}" style="background:none !important">
                    <img class="rounded float-left mx-auto mr-4" src="{{ asset('frontside/dist/img/favicon.jpeg') }}"
                        id="navbar-logo">
                </a>
                <button class="navbar-toggler mt-2" type="button" data-toggle="collapse" data-target="#navbarSupportedContent"
                    aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                    <i class="fa fa-bars" style="color:white"></i>
                </button>
        
                <div class="collapse navbar-collapse text-align center" id="navbarSupportedContent">
        
                    <ul class="navbar-nav w-100" style="display: flex;justify-content: center;">
                        @if (Route::has('login'))
                            @auth
                                <h1 class="position" style="color: #0e3e66"> <b>Multi-Role Dashboard </b></h1>
                            @endauth
                        @endif
                    </ul>
                    <div class="mt-4 d-inline-flex p-3 float-right ml-auto">
                        @if (Route::has('login'))
        
                            @auth
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <a href="{{ route('logout') }}" class="btn bg-orange rounded-0 my-2 my-sm-0 mr-2"
                                        onclick="event.preventDefault();
                                                                this.closest('form').submit();">Logout</a>
                                </form>
                            @else
                                    <a href="/register" class="btn bg-orange rounded-0 my-2 my-sm-0 mr-2"
                                        type="submit">Register</a>
                                    <a href="/login" class="btn bg-orange rounded-0 my-2 my-sm-0 mr-2" type="submit">Login</a>
                            @endauth
                        @endif
                        <!-- <a href="">
                            <i class="fa fa-sign-in-alt fa-lg ml-2 mt-2" style="font-size:1.64em;color:#242121;"></i>
                        </a> -->
                    </div>
                </div>
            </nav>
        </header>
        
         <!-- Google tag (gtag.js) -->
         <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
         <script>
           window.dataLayer = window.dataLayer || [];
           function gtag(){dataLayer.push(arguments);}
           gtag('js', new Date());
           gtag('config', 'G-MEJMNHHFKH');
         </script>
    <!-- Content Area -->
    <div class="d-flex" id="main-content-wrapper-div">
        @yield('content')
    </div>
    
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    {{-- <script src="https://cdn.jsdelivr.net/npm/jquery@3.6.0/dist/jquery.slim.min.js"></script> --}}
    <script src="{{asset('js/jquery.slim.min.js')}}"></script>
    <script
  src="https://code.jquery.com/jquery-3.4.1.min.js"
  integrity="sha256-CSXorXvZcTkaix6Yvo6HppcZGetbYMGWSFlBw8HfCJo="
  crossorigin="anonymous"></script>
    {{-- <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script> --}}
    {{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/js/bootstrap.bundle.min.js"></script> --}}
    <script src="{{asset('js/bootstrap.bundle.min.js')}}"></script>
    <script src="{{asset('js/popper.min.js')}}"></script>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.2.0/css/datepicker.min.css" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.2.0/js/bootstrap-datepicker.min.js"></script>

    
    @yield('script')
    

         <!-- Google tag (gtag.js) -->
     <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
     <script>
       window.dataLayer = window.dataLayer || [];
       function gtag(){dataLayer.push(arguments);}
       gtag('js', new Date());
       gtag('config', 'G-MEJMNHHFKH');
     </script>
</body>
</html>

