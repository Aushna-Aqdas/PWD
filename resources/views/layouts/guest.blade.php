<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>SW&BM</title>
    <link rel="icon" type="image/x-icon" href="images/Logo png-01.png" />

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

    <style>
        .button {
            padding: 0.5rem 1rem;
            border-radius: 0.25rem;
            color: #ffffff;
            margin: 0 2rem;
        }
        .button.blue {
            background: #4299e1;
        }
        .button.blue:hover {
            background: #2b6cb0;
        }
        @media only screen and (min-width: 576px) {
            .articlebtns {
                width: 250px;
            }
            .article1 {
                margin-right: 10px;
            }
            .articleimgs {
                margin-top: 10px;
                margin-left: 63px;
            }
            .articletxt {
                margin-left: 65px;
            }
        }
        @media only screen and (max-width: 576px) {
            .articlebtns {
                width: 250px;
            }
            .article1 {
                margin-bottom: 20px;
            }
            .articleimgs {
                margin-top: 10px;
                margin-left: 63px;
            }
            .articletxt {
                margin-left: 65px;
            }
            .formobile {
                margin-top: -160px;
            }
        }
    </style>
</head>
<body style="background-color: #6286c2">
    <div class="container my-12 mx-auto px-4 md:px-12">
        <?php
            $currentRoute = request()->route()->getName();
            $showHeading = $currentRoute === 'register';
            $showHimmatCard = in_array($currentRoute, ['login', 'register']);
        ?>
        @if ($showHeading)
            <h1 class="text-center pb-2" style="font-weight: bold;">For Already Registered PWD</h1>
        @endif

        <div class="formobile flex flex-wrap justify-center -mx-1 lg:-mx-4">
            <!-- Verification Box -->
            <article class="overflow-hidden rounded-lg shadow-lg articlebtns article1" style="background-color:white;">
                <a href="/verification">
                    <img alt="Verification" class="block h-auto w-auto articleimgs" src="{{ asset('images/checked.png') }}">
                </a>
                <header class="flex items-center justify-between leading-tight p-2 md:p-4">
                    <h1 class="text-lg articletxt">
                        <a class="no-underline hover:underline text-black" href="/verification">
                            Verification
                        </a>
                    </h1>
                </header>
            </article>

            <!-- Himmat Card Verification Box (Only on login/register) -->
            @if ($showHimmatCard)
                <article class="overflow-hidden rounded-lg shadow-lg articlebtns article1" style="background-color:white;">
                    <a href="/himmatcard-verification">
                        <img alt="Himmat Card Verification" class="block h-auto w-auto articleimgs" src="{{ asset('images/checked.png') }}">
                    </a>
                    <header class="flex items-center justify-between leading-tight p-2 md:p-4">
                        <h1 class="text-lg articletxt">
                            <a class="no-underline hover:underline text-black" href="/himmatcard-verification">
                                Himmat Card Verification
                            </a>
                        </h1>
                    </header>
                </article>
            @endif
        </div>
    </div>

    <!-- Blade slot for page content -->
    {{ $slot }}
</body>
</html>
