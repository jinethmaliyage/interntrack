<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'InternTrack') }}</title>

    <script>
        (function () {
            try {
                if (localStorage.getItem('theme') === 'light') {
                    document.documentElement.classList.add('light');
                }
            } catch (e) {}
        })();

        function toggleTheme() {
            var light = document.documentElement.classList.toggle('light');
            try { localStorage.setItem('theme', light ? 'light' : 'dark'); } catch (e) {}
            return light;
        }
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
    <div class="flex min-h-screen flex-col">

        <header class="flex items-center justify-between border-b border-line/10 px-4 py-3 sm:px-8">
            <a href="/" class="flex items-center gap-3">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-accent font-display text-lg font-bold text-accent-fg">I</span>
                <span class="font-display text-xl font-bold tracking-tight">InternTrack</span>
            </a>

            <div class="flex items-center gap-2">
                <button type="button" x-data="{ light: document.documentElement.classList.contains('light') }"
                        @click="light = toggleTheme()"
                        class="flex h-9 w-9 items-center justify-center rounded-full border border-line/15 bg-surface text-fg transition hover:bg-raised"
                        aria-label="Toggle theme">
                    <svg x-show="!light" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="4" />
                        <path stroke-linecap="round" d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41" />
                    </svg>
                    <svg x-show="light" x-cloak class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1111.21 3 7 7 0 0021 12.79z" />
                    </svg>
                </button>

                @if (request()->routeIs('login'))
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-primary !py-2">Register</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="btn-primary !py-2">Log in</a>
                @endif
            </div>
        </header>

        <main class="flex flex-1 items-center justify-center px-4 py-10">
            <div class="w-full max-w-sm animate-fade-up rounded-2xl border border-line/10 bg-surface p-6 sm:p-8">
                {{ $slot }}
            </div>
        </main>
    </div>
</body>
</html>