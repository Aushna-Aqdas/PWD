<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>PWD's</title>
        <link rel="icon" type="image/x-icon" href="assets/img/icon.png" />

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
<div class="p-5">
  <div class="flex bg-white" x-data="{isClose: true, toggle: true}">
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
          <li >
            <a href="{{ route('dashboard') }}" style="color: white" class="block p-3 border-b border-gray-900 hover:text-orange-400">
              <i class="fas fa-home fa-fw"></i>
              <span class="hidden-item">Dashbaord</span>
            </a>
          </li>
          <li>
          
            <a href="{{ route('user-registration.create') }}" style="color: white" class="block p-3 border-b border-gray-900 hover:text-orange-400">
              <i class="fas fa-id-card-alt fa-fw"></i>
              <span class="hidden-item">PWD Registration Form</span>
            </a>
          </li>
          <li>
          
            <a href="{{ route('user-registration.index') }}" style="color: white" class="block p-3 border-b border-gray-900 hover:text-orange-400">
              <i class="fas fa-file-alt fa-fw"></i>
              <span class="hidden-item">PWD'S Detail</span>
            </a>
          </li>
          {{-- <li>
          
          <a href="{{ route('appointment.create') }}" style="color: white" class="block p-3 border-b border-gray-900 hover:text-orange-400">
            <i class="fas fa-calendar-alt fa-fw"></i>
            <span class="hidden-item">Appointment Booking</span>
          </a>
        </li> --}}
        <li>
          
          <a href="{{ route('appointment.index') }}" style="color: white" class="block p-3 border-b border-gray-900 hover:text-orange-400">
            <i class="fas fa-file-alt fa-fw"></i>
            <span class="hidden-item">Appointment Details</span>
          </a>
        </li>
        <li>
          
          <a href="{{ route('doctor-profile.index') }}" style="color: white" class="block p-3 border-b border-gray-900 hover:text-orange-400">
            <i class="fas fa-id-card-alt fa-fw"></i>
            <span class="hidden-item">Doctor Profiles</span>
          </a>
        </li>
        <li>
          
          <a href="{{ route('medicalreport.index') }}" style="color: white" class="block p-3 border-b border-gray-900 hover:text-orange-400">
            <i class="fas fa-id-card-alt fa-fw"></i>
            <span class="hidden-item">Medical Reports</span>
          </a>
        </li>
        <li>
          
          <a href="{{ route('assessmentreport.index') }}" style="color: white" class="block p-3 border-b border-gray-900 hover:text-orange-400">
            <i class="fas fa-id-card-alt fa-fw"></i>
            <span class="hidden-item">Assessment Reports</span>
          </a>
        </li>
          <li>
            <a href="javascript:;" @click="toggle=!toggle" class="flex items-center p-3 border-b border-gray-900 hover:text-orange-400">
              <div class="flex-1">
               
            </ul>
          </li>
        </ul>
      </div>
      <a href="javascript:;" class="block p-4 text-center bg-white">
        {{-- <i class="fas fa-power-off text-red-500"></i> --}}
      </a>
    </div>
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
    </body>
</html>
