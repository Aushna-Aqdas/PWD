<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>SW&BM</title>
        <link rel="icon" type="image/x-icon" href="images/Logo png-01.png" />

        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap">
        <link rel="stylesheet" href="{{ mix('css/app.css') }}">

        @livewireStyles

        <script src="{{ mix('js/app.js') }}" defer></script>
        {{ $head ?? '' }}
        <style>
            .assigned-app-layout-shell {
                min-height: 100vh;
                display: flex;
                flex-direction: column;
                background: #f3f6fb;
                overflow-x: hidden;
            }

            .assigned-app-layout-inner {
                width: min(100%, 1280px);
                margin: 0 auto;
                padding: 0 18px;
                box-sizing: border-box;
            }

            @media only screen and (max-width: 576px) {
                .assigned-app-layout-inner {
                    padding: 0 10px;
                }
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="assigned-app-layout-shell">
            @if(request()->is('faqs') || request()->is('disclaimer'))
                @include('partials.public-header')
            @else
                @livewire('navigation-dropdown')
            @endif

            <header class="shadow" style="background-color: #0E3E65">
                <div class="assigned-app-layout-inner py-2">
                    {{ $header ?? '' }}
                </div>
            </header>

            <main class="flex-1">
                <div class="assigned-app-layout-inner">
                    {{ $slot }}
                </div>
            </main>
        </div>

        {{ $scripts ?? '' }}
        @stack('modals')

        @livewireScripts
    </body>
</html>
