<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="sync-url" content="{{ url('/workouts/sync') }}">

        <title>@yield('title', config('app.name', 'SALES FIT'))</title>

        <!-- Favicon & App Icons -->
        <link rel="icon" type="image/png" href="{{ asset('images/sales-fit-icon.png') }}">
        <link rel="apple-touch-icon" href="{{ asset('images/sales-fit-icon.png') }}">
        <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">

        <!-- PWA Meta -->
        <meta name="theme-color" content="#080808">
        <meta name="apple-mobile-web-app-capable" content="yes">
        <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
        <meta name="apple-mobile-web-app-title" content="SALES FIT">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/sales-fit.css', 'resources/js/sales-fit.js', 'resources/js/offline.js'])
    </head>
    <body class="sf-body">
        <!-- Offline Indicator -->
        <div id="sf-offline-banner" class="sf-offline-banner" style="display:none">
            <span id="sf-offline-text">Sem conexão — treino salvo neste dispositivo</span>
        </div>

        @stack('svg-sprites')
        <a href="#sf-main" class="sr-only focus:not-sr-only">Pular para o conteúdo</a>
        <div class="sf-app @yield('app-mode')">
            {{-- Sidebar (desktop) --}}
            @include('components.sidebar')

            <div class="sf-shell">
                {{-- Header (mobile) --}}
                @include('components.header')

                {{-- Page Content --}}
                <main id="sf-main" class="sf-main">
                    @yield('content')
                </main>
            </div>

            {{-- Bottom Navigation (mobile) --}}
            @include('components.bottom-nav')
        </div>

        <script>
        if ('serviceWorker' in navigator) {
            navigator.serviceWorker.register('{{ asset("sw.js") }}').then(function (reg) {
                reg.addEventListener('updatefound', function () {
                    var newWorker = reg.installing;
                    if (newWorker) {
                        newWorker.addEventListener('statechange', function () {
                            if (newWorker.state === 'activated' && navigator.serviceWorker.controller) {
                                newWorker.postMessage({ type: 'SKIP_WAITING' });
                            }
                        });
                    }
                });
            });
        }

        (function () {
            var banner = document.getElementById('sf-offline-banner');
            var text = document.getElementById('sf-offline-text');
            if (!banner || !text) return;

            function showOffline() {
                text.textContent = 'Sem conexão — treino salvo neste dispositivo';
                banner.style.display = 'flex';
                banner.className = 'sf-offline-banner sf-offline-banner--offline';
            }

            function showSyncing() {
                text.textContent = 'Conexão restaurada — sincronizando...';
                banner.style.display = 'flex';
                banner.className = 'sf-offline-banner sf-offline-banner--syncing';
            }

            function showSynced() {
                text.textContent = 'Treino sincronizado';
                banner.className = 'sf-offline-banner sf-offline-banner--synced';
                setTimeout(function () {
                    banner.style.display = 'none';
                }, 3000);
            }

            function showError() {
                text.textContent = 'Falha na sincronização — tentando novamente...';
                banner.style.display = 'flex';
                banner.className = 'sf-offline-banner sf-offline-banner--error';
                setTimeout(function () {
                    banner.style.display = 'none';
                }, 5000);
            }

            if (!navigator.onLine) {
                showOffline();
            }

            window.addEventListener('offline', showOffline);

            window.addEventListener('online', function () {
                showSyncing();
                if (typeof window.SFSync !== 'undefined' && window.SFSync.processQueue) {
                    window.SFSync.processQueue().then(function (count) {
                        if (count > 0) {
                            showSynced();
                        } else {
                            banner.style.display = 'none';
                        }
                    }).catch(function () {
                        showError();
                    });
                } else {
                    setTimeout(function () { banner.style.display = 'none'; }, 2000);
                }
            });
        })();
        </script>
    </body>
</html>
