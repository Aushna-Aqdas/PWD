<head>
<link href="css/styles.css" rel="stylesheet" />
<style>
    @media only screen and (min-width: 576px) {
        .lrnav{
            margin-bottom: 20px
        }
}
</style>

 <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>
</head>
<nav class="navbar navbar-expand-lg bg-secondary text-uppercase text-sm-left fixed-top lrnav" id="mainNav">
            <div class="container">
                <a class="navbar-brand js-scroll-trigger" href="/" ><i class="fas fa-wheelchair fa-2x"></i>{{"__PWD's"}} </a>
                {{-- <a class="navbar-brand js-scroll-trigger" ><i class="fas fa-wheelchair fa-2x"></i>{{"__PWD's"}} </a> --}}
                <button class="navbar-toggler navbar-toggler-right text-uppercase font-weight-bold bg-primary text-white rounded" type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                    <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ route('register') }}" class="ml-4 text-sm text-gray-700 underline">Register</a>
                    <i class="fas fa-bars"></i>
                </button>
                <div class="collapse navbar-collapse" id="navbarResponsive">
                    <ul class="navbar-nav ml-auto">
                  
                        
                        @if (Route::has('login'))
                
                        @auth
     
                         {{-- <!-- <li class="nav-item mx-0 mx-lg-1"> <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/dashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a></li> --> --}}
                          <li class="nav-item mx-0 mx-lg-1"> 
                              
                            {{-- <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger"> --}}
                         @if(auth()->user()->hasrole('Admin'))
                        <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/admindashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                             @elseif(auth()->user()->hasrole('DD'))
                             <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/dddashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                             @elseif(auth()->user()->hasrole('Medical Board'))
                             <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/MBdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                             @elseif(auth()->user()->hasrole('AMIS'))
                             <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/amisdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                             @elseif(auth()->user()->hasrole('Assessment Board'))
                             <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/abdashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                             @elseif(auth()->user()->hasrole('QA role'))
                             <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/vendordashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                             @elseif(auth()->user()->hasrole('vendor'))
                             <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/filesentrydashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                             @else(auth()->user()->hasrole('user'))
                             <a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ url('/dashboard') }}" class="text-sm text-gray-700 underline">Dashboard</a>
                            
                             @endif
                         
                         </li>    
                         @else
                    <li class="nav-item mx-0 mx-lg-1"><a  class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ route('login') }}" class="text-sm text-gray-700 underline">Login</a></li>

                        @if (Route::has('register'))
                        <li class="nav-item mx-0 mx-lg-1"><a class="nav-link py-3 px-0 px-lg-3 rounded js-scroll-trigger" href="{{ route('register') }}" class="ml-4 text-sm text-gray-700 underline">Register</a></li>
                        @endif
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
            <x-jet-application-mark class="fas fa-wheelchair fa-2x" style="width : 50px"/>
            {{-- <p>&#9855;</p> --}}
        </x-slot>

        <x-jet-validation-errors class="mb-4" />

        @if (session('status'))
            <div class="mb-4 font-medium text-sm text-green-600">
                {{ session('status') }}
            </div>
        @endif
        
        <form method="get" action="/otps">
            @csrf

            
            <div>
                <x-jet-label value="{{ __('CNIC') }}" />
                <x-jet-input  id="cnic" maxlength="13"  pattern="[0-9]{13}" style="color: black" class="block mt-1 w-full form-control{{ $errors->has('cnic') || $errors->has('email') ? ' is-invalid' : '' }}" type="text" name="cnic" value="{{  old('email') }}" required autofocus />
                   
            </div>

            <div class="mt-4">
                <x-jet-label for="number" value="{{ __('Phone Number') }}" />
                <x-jet-input style="color: black" id="number" maxlength="11"  pattern="[0-9]{11}" class="block mt-1 w-full" type="number" name="number"  />
            </div>

           

            <button type="submit" class="btn btn-dark" style="margin-left:150px; margin-top:20px;" >Submit</button>
            </div>
        </form>
    </x-jet-authentication-card>
</x-guest-layout>
        </body>

