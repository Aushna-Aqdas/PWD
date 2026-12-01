
<style>

     .urdu-text {
    font-family: 'JameelNoori', Arial, sans-serif;
}
    </style>

<nav class="navbar navbar-expand-lg" style="background-color:#4c0604; color:white;">
    <img src="{{ asset('images/dheeranilogo.png') }}" alt="" style="width:90px; padding:1%">
    <a class="navbar-brand" href="/" style="color:white">
        <b class="brand-name"><span1 class="urdu-text">پنجاب دِھی رانی پروگرام</span><br>
            <p style="color:white;margin-top:0%; font-size:10px;">Chief Minister Maryam Nawaz Sharif <br>
                Collective Marriages Programme<p>
                            </b>
    </a>

    <button class="navbar-toggler border-0 sidebarToggle" type="button" data-toggle="collapse" data-target="#navigation">
        {{-- <i id="menuIcon" class="fas fa-bars h4" style="color: white;" onclick="toggleMenuIcon()"></i> --}}
        <div class="logout-button">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <a class="btn btn-sm btn" style="background-color:#4c0604; color:white; border: 1px solid white"
                   onmouseover="this.style.backgroundColor='white'; this.style.color='#4c0604';"
                   onmouseout="this.style.backgroundColor='#4c0604'; this.style.color='white';"
                   href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();">
                    {{ __('Logout') }}
                </a>
            </form>
        </div>

    </button>
    <div class="collapse navbar-collapse text-center" id="navigation">
        <ul class="navbar-nav mx-auto align-items-center">
            <!-- Navbar links -->
        </ul>
        @auth
        <!-- Logout button in navbar for non-DD pages -->
        <div class="logout-button">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <a class="btn btn-sm btn" style="background-color:#4c0604; color:white; border: 1px solid white"
                   onmouseover="this.style.backgroundColor='white'; this.style.color='#4c0604';"
                   onmouseout="this.style.backgroundColor='#4c0604'; this.style.color='white';"
                   href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();">
                    {{ __('Logout') }}
                </a>
            </form>
        </div>
                @else
        <a href="/login" class="btn btn-sm btn" style="background-color:#4c0604; color:white; border: 1px solid white"

        onmouseover="this.style.backgroundColor='white'; this.style.color='#4c0604';"
        onmouseout="this.style.backgroundColor='#4c0604'; this.style.color='white';"
>Login</a>
        @endauth
    </div>
</nav>
<script>
    function toggleMenuIcon() {
        var icon = document.getElementById("menuIcon");
        if (icon.classList.contains("fa-bars")) {
            icon.classList.remove("fa-bars");
            icon.classList.add("fa-times"); // This changes to the "X" icon
        } else {
            icon.classList.remove("fa-times");
            icon.classList.add("fa-bars");  // This changes back to the "bars" icon
        }
    }
</script>

@yield('content')

