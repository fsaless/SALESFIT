<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SALES FIT') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/sales-fit.css', 'resources/js/sales-fit.js'])
    </head>
    <body class="sf-body">
        <div class="sf-guest">
            <div class="sf-guest__card">
                <a href="/" class="sf-guest__brand" aria-label="SALES FIT">
                    @if(file_exists(public_path('images/brand/logo-sales-fit.png')))
                        <img src="{{ asset('images/brand/logo-sales-fit.png') }}" alt="SALES FIT" height="48">
                    @else
                        <img src="{{ asset('images/brand/logo-sales-fit.svg') }}" alt="SALES FIT" height="48">
                    @endif
                    <span class="sf-brand__name" style="font-size:20px;">SALES<b>FIT</b></span>
                </a>

                <div class="sf-guest__form">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
