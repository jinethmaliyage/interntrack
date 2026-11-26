<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'InternTrack') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,500;12..96,700&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-paper text-ink" x-data="{ open: false }">

    @php
        $links = [
            ['route' => 'dashboard', 'label' => 'Dashboard', 'match' => 'dashboard', 'icon' => 'M3 12l9-9 9 9M5 10v10h5v-6h4v6h5V10'],
            ['route' => 'applications.index', 'label' => 'Applications', 'match' => 'applications.*', 'icon' => 'M9 5h6M9 9h6M9 13h4M5 3h14a1 1 0 011 1v16a1 1 0 01-1 1H5a1 1 0 01-1-1V4a1 1 0 011-1z'],
            ['route' => 'profile.edit', 'label' => 'Profile', 'match' => 'profile.*', 'icon' => 'M12 12a4 4 0 100-8 4 4 0 000 8zM4 21a8 8 0 0116 0'],
        ];
    @endphp

    <div class="min-h-screen lg:flex">

        <!-- Mobile top bar -->
        <div class="lg:hidden flex items-center justify-between bg-white border-b border-gray-200 px-4 py-3">
            <span class="font-display text-lg font-bold text-brand-700">InternTrack</span>
            <button @click="open = !open" class="p-2 rounded-lg text-ink-soft hover:bg-gray-100" aria-label="Open menu">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <!-- Sidebar -->
        <aside class="hidden lg:flex lg:flex-col lg:w-64 lg:shrink-0 lg:sticky lg:top-0 lg:h-screen bg-white border-r border-gray-200 p-5"
               :class="{ '!flex flex-col': open }">

            <a href="{{ route('dashboard') }}" class="hidden lg:flex items-center gap-2 mb-8">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-600 text-white font-display font-bold">I</span>
                <span class="font-display text-xl font-bold tracking-tight">InternTrack</span>
            </a>

            <nav class="flex-1 space-y-1">
                @foreach ($links as $link)
                    @php $active = request()->routeIs($link['match']); @endphp
                    <a href="{{ route($link['route']) }}"
                       class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition
                              {{ $active ? 'bg-brand-50 text-brand-700' : 'text-ink-soft hover:bg-gray-100 hover:text-ink' }}">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $link['icon'] }}" />
                        </svg>
                        {{ $link['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="border-t border-gray-200 pt-4 mt-4">
                <div class="flex items-center gap-3 mb-3">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-100 text-brand-700 text-sm font-semibold">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </span>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold">{{ Auth::user()->name }}</p>
                        <p class="truncate text-xs text-ink-soft">{{ Auth::user()->email }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full rounded-xl px-3 py-2 text-left text-sm font-medium text-ink-soft hover:bg-gray-100">
                        Log out
                    </button>
                </form>
            </div>
        </aside>

        <!-- Page content -->
        <div class="flex-1 min-w-0">
            @isset($header)
                <header class="px-4 sm:px-8 pt-8">
                    {{ $header }}
                </header>
            @endisset

            <main class="px-4 sm:px-8 py-6">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>