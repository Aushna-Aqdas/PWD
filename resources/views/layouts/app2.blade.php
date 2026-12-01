<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">

        <!-- Styles -->
        <link rel="stylesheet" href="{{ mix('css/app.css') }}">

        @livewireStyles

        <!-- Scripts -->
        <script src="{{ mix('js/app.js') }}" defer></script>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @livewire('navigation-dropdown')

            <!-- Page Heading -->
            <header class="bg-white shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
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
<div class="p-5">
  <div class="flex bg-gray-300" x-data="{isClose: true, toggle: true}">
    <div id="menu" class="bg-gray-800 flex flex-col justify-between" :class="{'is-close': isClose, 'w-16': isClose, 'w-48': !isClose}" @mouseover="isClose=false" @mouseleave="isClose=true">
      <div>
        <div class="h-16 bg-blue-500 text-white flex items-center justify-center">
          <a class="block px-5 text-white text-lg h-8 flex items-center justify-center" href="javascript:;">
            <span class="bg-blue-700 rounded-full h-8 w-8 flex items-center justify-center">
              <i class="fas fa-wheelchair fa-fw"></i>
            </span>
            <span class="hidden-item px-2">PWD MIS</span>
          </a>
        </div>
        <ul class="text-white">
          <li>
            <a href="javascript:;" class="block p-3 border-b border-gray-900 hover:text-orange-400">
              <i class="fas fa-home fa-fw"></i>
              <span class="hidden-item">Dashbaord</span>
            </a>
          </li>
          <li>
          
            <a href="{{ route('pwdboard') }}" class="block p-3 border-b border-gray-900 hover:text-orange-400">
              <i class="fas fa-id-card-alt fa-fw"></i>
              <span class="hidden-item">PWD Registration Form</span>
            </a>
          </li>
          <li>
          
            <a href="{{ route('appointment') }}" class="block p-3 border-b border-gray-900 hover:text-orange-400">
              <i class="fas fa-file-alt fa-fw"></i>
              <span class="hidden-item">PWD'S Detail</span>
            </a>
          </li>
          <li>
          
          <a href="{{ route('appointment') }}" class="block p-3 border-b border-gray-900 hover:text-orange-400">
            <i class="fas fa-calendar-alt fa-fw"></i>
            <span class="hidden-item">Appointment Booking</span>
          </a>
        </li>
        <li>
          
          <a href="{{ route('appointmentdetail') }}" class="block p-3 border-b border-gray-900 hover:text-orange-400">
            <i class="fas fa-file-alt fa-fw"></i>
            <span class="hidden-item">Appointment Detail</span>
          </a>
        </li>
          <li>
            <a href="javascript:;" @click="toggle=!toggle" class="flex items-center p-3 border-b border-gray-900 hover:text-orange-400">
              <div class="flex-1">
                <i class="fas fa-sitemap fa-fw"></i>
                <span class="hidden-item">Sitemap</span>
              </div>
              <i class="hidden-item fas" :class="{'fa-angle-right': toggle, 'fa-angle-down': !toggle }"></i>
            </a>
            <ul class="hidden-item bg-gray-900" :class="{'hidden': toggle}">
              <li class="border-b border-gray-800">
                <a href="javascript:;" class="block px-8 py-3 hover:text-orange-400">Page 1</a>
              </li>
              <li class="border-b border-gray-800">
                <a href="javascript:;" class="block px-8 py-3 hover:text-orange-400">Page 2</a>
              </li>
              <li class="border-b border-gray-800">
                <a href="javascript:;" class="block px-8 py-3 hover:text-orange-400">Page 3</a>
              </li>
            </ul>
          </li>
        </ul>
      </div>
      <a href="javascript:;" class="block p-4 text-center bg-gray-900">
        <i class="fas fa-power-off text-red-500"></i>
      </a>
    </div>
    <div class="flex-1 h-full min-h-screen">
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
    </body>
</html>
