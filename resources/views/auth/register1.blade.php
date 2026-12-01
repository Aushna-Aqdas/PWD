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
                <a class="navbar-brand js-scroll-trigger" href="/we" ><i class="fas fa-wheelchair fa-2x"></i>{{"__PWD's"}} </a>
                <button class="navbar-toggler navbar-toggler-right text-uppercase font-weight-bold bg-primary text-white rounded" type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                    Menu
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
            <x-jet-authentication-card-logo class="fas fa-wheelchair fa-2x" />
        </x-slot>

        <x-jet-validation-errors class="mb-4" />

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div>
                <x-jet-label for="name" value="{{ __('Name') }}" />
                <x-jet-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            </div>

            <div class="mt-4">
                <x-jet-label for="email" value="{{ __('Email') }}" />
                <x-jet-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')"  />
            </div>
            <div>
                <x-jet-label value="{{ __('CNIC') }}" />
                <x-jet-input class="block mt-1 w-full" type="text" name="cnic" :value="old('cnic')" autocomplete="cnic" />
            </div>
            {{-- <div> --}}
                {{-- <x-jet-label for="district" value="{{ __('District') }}" /> --}}

													{{-- <select style="display:none;" class="block mt-1 w-full" id="district" name="district" required>
														<option  style="display:none;" class="block mt-1 w-full" value="{{ $value->id }}">{{ $value->name }}</option>
														@foreach (App\Models\Districtofd::all() as $key => $value)
														<option  style="display:none;" class="block mt-1 w-full" value="{{ $value->id }}">{{ $value->name }}</option>
																						  @endforeach
														</select> --}}
                 <x-jet-input id="district" class="block mt-1 w-full" type="hidden" name="district" :value="old('district')" autocomplete="district"  /> 
            {{-- </div> --}}

            {{-- <div class="block mt-1 w-full">
                
                    <select  style="display:none;" class="block mt-1 w-full" id="board" name="board" required>
                        @foreach (App\Models\Mboard::all() as $key => $value)
                        <option  style="display:none;" class="col-xs-12 col-sm-12 col-md-12" value="{{ $value->id }}">{{ $value->name }}</option>
                      @endforeach
                        </select> --}}
                    {{-- <strong>District:</strong>--}}
                  
               
            {{-- </div> --}}
            <x-jet-input id="board" class="block mt-1 w-full" type="hidden" name="board" :value="old('board')" autocomplete="board"  /> 


            <div class="mt-4">
                <x-jet-label for="password" value="{{ __('Password') }}" />
                <x-jet-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            </div>

            <div class="mt-4">
                <x-jet-label for="password_confirmation" value="{{ __('Confirm Password') }}" />
                <x-jet-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            </div>
<input type="hidden" name="roles" value="user">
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
</x-guest-layout></body>

