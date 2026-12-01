<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>SW&BM</title>
  <link rel="icon" type="image/x-icon" href="images/Logo png-01.png" />
        <!-- <link rel="icon" type="image/x-icon" href="assets/img/icon.png" /> -->

        <!-- Fonts -->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">

        <!-- Styles -->
        <link rel="stylesheet" href="{{ mix('css/app.css') }}">

        @livewireStyles

        <!-- Scripts -->
        <script src="{{ mix('js/app.js') }}" defer></script>
        <style>
          @media only screen and (max-width: 576px) {
            .mobilenavbar{
              width: 1220px;
            }
}
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="mobilenavbar min-h-screen bg-gray-100">
           
        @if(request()->is('faqs') || request()->is('disclaimer'))
        @include('partials.public-header') {{-- Guest Header for FAQs & Disclaimer --}}
    @elseif(Auth::check())
        @livewire('navigation-dropdown') {{-- Default Header for Logged-in Users --}}
    @endif

            <!-- Page Heading -->
            <header class=" shadow" style="background-color: #0E3E65">
                <div class="max-w-7xl mx-auto py-2 px-2 sm:px-2 lg:px-2">
                    {{ $header ?? ''  }}
                </div>
            </header>

            <!-- Page Content -->
            <main>
            <!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://unpkg.com/tailwindcss@1.9.6/dist/tailwind.min.css" rel="stylesheet">
   
</head>
<body class="h-screen overflow-hidden flex items-center justify-center" style="background: #edf2f7;">
    <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous"/>
<style>
  .is-close {
    text-align: center;
  }
  .is-close .hidden-item {
    display: none;
  }
</style>
<div>
  <div class="flex bg-white" x-data="{isClose: true, toggle: true}">
   
    <div class="flex-1 h-full min-h-screen" style="">
    @yield('content')
      
     



    
    </div>
    
  </div>


</div>


<script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.x.x/dist/alpine.min.js"></script>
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

            </main>
        </div>

        @stack('modals')

        @livewireScripts

        @yield('scripts')
    </body>
</html>
