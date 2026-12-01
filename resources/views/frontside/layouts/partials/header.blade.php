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
<header id="header" class="main-header" style="border-top: 1px solid #009a71;border-bottom: 1px solid #efefef;box-shadow: 0px 0px 2px 2px #efefef;background-color:white;">
    <nav class="navbar navbar-expand-lg">
        <a class="navbar-brand" href="{{ url('/') }}" style="background:none !important">
            <img class="rounded float-left mx-auto mr-4" src="{{ asset('frontside/dist/img/favicon.jpeg') }}" id="navbar-logo">
        </a>
        <button class="navbar-toggler mt-2" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <i class="fa fa-bars" style="color:white"></i>
        </button>

        <div class="collapse navbar-collapse text-align center" id="navbarSupportedContent">

            <ul class="navbar-nav w-100" style="display: flex;justify-content: center;">
                @if (Route::has('login'))
                    @auth
                        @php
                            $selectedRole = Session::get('selected_role');
                        @endphp

                        @if ($selectedRole)
                            {{-- Session-based role display --}}
                            @if($selectedRole == 'serviceprovider')
                                <h1 class="position" style="color: #0e3e66"> <b>Service Provider Dashboard</b></h1>
                            @elseif($selectedRole == 'minister')
                                <h1 class="position" style="color: #0e3e66"> <b>SW&BM Dashboard</b></h1>
                            @elseif($selectedRole == 'Secretary')
                                <h1 class="position" style="color: #0e3e66"> <b>SW&BM Dashboard</b></h1>
                            @elseif($selectedRole == 'HCBOP')
                                <h1 class="position" style="color: #0e3e66"> <b>HC BOP Dashboard</b></h1>
                            @elseif($selectedRole == 'campofficer')
                                <h1 class="position" style="color: #0e3e66"> <b>Camp Officer Dashboard</b></h1>
                            @else
                                <h1 class="position" style="color: #0e3e66"> <b>PWD`s Dashboard</b></h1>
                            @endif
                        @else
                            {{-- Fallback to default role-checking logic --}}
                            @if (auth()->user()->hasrole('serviceprovider'))
                                <h1 class="position" style="color: #0e3e66"> <b>Service Provider Dashboard</b></h1>
                            @elseif(auth()->user()->hasrole('minister'))
                                <h1 class="position" style="color: #0e3e66"> <b>SW&BM Dashboard</b></h1>
                            @elseif(auth()->user()->hasrole('Secretary'))
                                <h1 class="position" style="color: #0e3e66"> <b>SW&BM Dashboard</b></h1>
                            @elseif(auth()->user()->hasrole('HCBOP'))
                                <h1 class="position" style="color: #0e3e66"> <b>HC BOP Dashboard</b></h1>
                            @elseif(auth()->user()->hasrole('campofficer'))
                                <h1 class="position" style="color: #0e3e66"> <b>Camp Officer Dashboard</b></h1>
                            @else
                                <h1 class="position" style="color: #0e3e66"> <b>PWD`s Dashboard</b></h1>
                            @endif
                        @endif
                    @endauth
                @else
                    <h1 class="position" style="color: #0e3e66"> <b>PWD`s Dashboard</b></h1>
                @endif
            </ul>

            <div class="mt-4 d-inline-flex p-3 float-right ml-auto">
                @if (Route::has('login'))
                    @auth
                        {{-- Your existing logout and dashboard buttons --}}
                        @if(auth()->user()->hasrole('Admin'))
                            <a href="{{ url('/admindashboard') }}" class="btn bg-orange rounded-0 my-2 my-sm-0 mr-2">Dashboard</a>
                        @elseif(auth()->user()->hasrole('verifier'))
                            <a href="{{ url('/verifier/dashboard') }}" class="btn bg-orange rounded-0 my-2 my-sm-0 mr-2">Dashboard</a>
                        {{-- More roles as needed --}}
                        @endif

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <a href="{{ route('logout') }}" class="btn bg-orange rounded-0 my-2 my-sm-0 mr-2" onclick="event.preventDefault(); this.closest('form').submit();">Logout</a>
                        </form>
                    @else
                        <a href="/register" class="btn bg-orange rounded-0 my-2 my-sm-0 mr-2">Register</a>
                        <a href="/login" class="btn bg-orange rounded-0 my-2 my-sm-0 mr-2">Login</a>
                    @endauth
                @endif
            </div>
        </div>
    </nav>
</header>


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