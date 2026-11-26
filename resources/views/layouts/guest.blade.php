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
<body class="font-sans antialiased bg-paper text-ink">
    <div class="min-h-screen lg:grid lg:grid-cols-2">

        <!-- Brand panel (desktop only) -->
        <div class="hidden lg:flex flex-col justify-between bg-brand-900 p-12 text-white">
            <a href="/" class="flex items-center gap-2">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-white font-display font-bold text-brand-700">I</span>
                <span class="font-display text-xl font-bold">InternTrack</span>
            </a>

            <div>
                <h2 class="max-w-md font-display text-4xl font-bold leading-tight tracking-tight">
                    Know where every internship application stands.
                </h2>
                <ul class="mt-8 space-y-3 text-brand-100">
                    <li class="flex items-center gap-3"><span class="h-2.5 w-2.5 rounded-full bg-blue-400"></span> Applied</li>
                    <li class="flex items-center gap-3"><span class="h-2.5 w-2.5 rounded-full bg-amber-400"></span> Interview</li>
                    <li class="flex items-center gap-3"><span class="h-2.5 w-2.5 rounded-full bg-emerald-400"></span> Offer</li>
                    <li class="flex items-center gap-3"><span class="h-2.5 w-2.5 rounded-full bg-rose-400"></span> Rejected</li>
                </ul>
            </div>

            <p class="text-sm text-brand-200">Track applications, interviews, and offers in one place.</p>
        </div>

        <!-- Form side -->
        <div class="flex min-h-screen items-center justify-center px-6 py-12 lg:min-h-0">
            <div class="w-full max-w-md">
                <a href="/" class="mb-8 flex items-center gap-2 lg:hidden">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-600 font-display font-bold text-white">I</span>
                    <span class="font-display text-xl font-bold">InternTrack</span>
                </a>

                <div class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-200/70 sm:p-8">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>
</body>
</html>