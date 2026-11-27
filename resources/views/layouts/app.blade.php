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
<body class="font-sans antialiased" x-data="{ open: false }">

    @php
        $links = [
            ['route' => 'dashboard', 'label' => 'Dashboard', 'match' => 'dashboard', 'icon' => 'M3 12l9-9 9 9M5 10v10h5v-6h4v6h5V10'],
            ['route' => 'applications.index', 'label' => 'Applications', 'match' => 'applications.*', 'icon' => 'M9 5h6M9 9h6M9 13h4M5 3h14a1 1 0 011 1v16a1 1 0 01-1 1H5a1 1 0 01-1-1V4a1 1 0 011-1z'],
            ['route' => 'profile.edit', 'label' => 'Profile', 'match' => 'profile.*', 'icon' => 'M12 12a4 4 0 100-8 4 4 0 000 8zM4 21a8 8 0 0116 0'],
        ];
    @endphp

    <div class="min-h-screen lg:flex">

        <!-- Sidebar -->
        <aside class="hidden flex-col border-r border-line/10 bg-page p-5 lg:sticky lg:top-0 lg:flex lg:h-screen lg:w-64 lg:shrink-0"
               :class="{ '!flex': open }">

            <a href="{{ route('dashboard') }}" class="mb-8 flex items-center gap-3">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-accent font-display text-lg font-bold text-accent-fg">I</span>
                <span class="font-display text-xl font-bold tracking-tight">InternTrack</span>
            </a>

            <nav class="flex-1 space-y-1">
                @foreach ($links as $link)
                    @php $active = request()->routeIs($link['match']); @endphp
                    <a href="{{ route($link['route']) }}"
                       class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition
                              {{ $active ? 'bg-raised text-fg' : 'text-muted hover:bg-raised/60 hover:text-fg' }}">
                        <svg class="h-5 w-5 {{ $active ? 'text-accent' : '' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $link['icon'] }}" />
                        </svg>
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="border-t border-line/10 pt-4">
                <div class="mb-3 flex items-center gap-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full border border-line/10 bg-raised text-sm font-semibold">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </span>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold">{{ Auth::user()->name }}</p>
                        <p class="truncate text-xs text-muted">{{ Auth::user()->email }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="flex w-full items-center gap-2 rounded-xl px-3 py-2 text-sm font-medium text-muted transition hover:bg-raised/60 hover:text-fg">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17l5-5-5-5M20 12H9M12 21H5a1 1 0 01-1-1V4a1 1 0 011-1h7" />
                        </svg>
                        Log out
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main area -->
        <div class="min-w-0 flex-1">

            <!-- Top bar -->
            <div class="sticky top-0 z-10 flex items-center justify-between gap-3 border-b border-line/10 bg-page/80 px-4 py-3 backdrop-blur sm:px-8">
                <div class="flex items-center gap-3">
                    <button @click="open = !open" class="rounded-lg p-2 text-muted hover:bg-raised lg:hidden" aria-label="Toggle menu">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    <span class="font-display text-lg font-bold lg:hidden">InternTrack</span>
                </div>

                <div class="flex items-center gap-2">
                    <form method="GET" action="{{ route('applications.index') }}" class="relative hidden sm:block">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="7" />
                            <path stroke-linecap="round" d="M20 20l-3.5-3.5" />
                        </svg>
                        <input type="search" name="q" value="{{ request('q') }}" placeholder="Search applications"
                               class="input w-64 rounded-full py-2 pl-9">
                    </form>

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
                </div>
            </div>

            @isset($header)
                <header class="animate-fade-up px-4 pt-8 sm:px-8">
                    {{ $header }}
                </header>
            @endisset

            <main class="animate-fade-up px-4 py-6 sm:px-8">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>