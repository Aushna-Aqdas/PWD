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

        <!-- Scripts -->
        <script src="https://cdn.jsdelivr.net/gh/alpinejs/alpine@v2.7.3/dist/alpine.js" defer></script>
         <!-- Google tag (gtag.js) -->
 <script async src="https://www.googletagmanager.com/gtag/js?id=G-MEJMNHHFKH"></script>
 <script>
   window.dataLayer = window.dataLayer || [];
   function gtag(){dataLayer.push(arguments);}
   gtag('js', new Date());
   gtag('config', 'G-MEJMNHHFKH');
 </script>

    </head>
    <body>
        <div class="font-sans text-gray-900 antialiased">
        <div class="grid grid-cols-6 gap-4">
  <div class="col-start-1 col-end-4">{{ $slot }}</div>
  <div class="col-end-7 col-span-3"> 
  <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg">
  <img src="{!! asset('icondashboard/4539342.png') !!}" alt="checklist" class="img" style="width:50%" ></div></div>
</div>
        
           
        </div>
    </body>
</html>
