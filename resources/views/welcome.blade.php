<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>InternTrack - Track every internship application in one place</title>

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

    @php
        $rows = [
            ['Orbit Systems', 'QA Intern', 'Interview', 'pill-interview', 'bg-amber-500'],
            ['Kite Digital', 'Data Analyst Intern', 'Offer', 'pill-offer', 'bg-emerald-500'],
            ['Lumen Analytics', 'BA Intern', 'Applied', 'pill-applied', 'bg-sky-400'],
            ['Nova Retail', 'BA Intern', 'Rejected', 'pill-rejected', 'bg-rose-500'],
        ];

        $steps = [
            ['Add an application', 'Log the company, role and dates in a quick form.'],
            ['Move it through stages', 'Applied, Interview, Offer or Rejected, one click away.'],
            ['Never miss a follow-up', 'Dates you set show up on your dashboard.'],
            ['See the big picture', 'Your pipeline and upcoming interviews at a glance.'],
        ];
    @endphp

    <!-- Header -->
    <header class="border-b border-line/10">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-3 sm:px-6">
            <a href="/" class="flex items-center gap-3">
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-accent font-display text-lg font-bold text-accent-fg">I</span>
                <span class="font-display text-xl font-bold tracking-tight">InternTrack</span>
            </a>

            <div class="flex items-center gap-3">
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

                @auth
                    <a href="{{ route('dashboard') }}" class="btn-primary !py-2">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="hidden text-sm font-medium transition hover:text-accent sm:inline">Log in</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-primary !py-2">Get started</a>
                    @endif
                @endauth
            </div>
        </div>
    </header>

    <!-- Hero -->
    <section class="mx-auto grid max-w-6xl items-center gap-12 px-4 py-16 sm:px-6 lg:grid-cols-2 lg:py-24">
        <div class="animate-fade-up">
            <span class="inline-flex items-center gap-2 rounded-full border border-line/15 px-3 py-1 text-xs text-muted">
                <span class="h-1.5 w-1.5 rounded-full bg-accent"></span>
                Built for internship season
            </span>

            <h1 class="mt-5 font-display text-4xl font-bold leading-[1.1] tracking-tight sm:text-5xl">
                Track every internship application in <span class="text-accent">one place.</span>
            </h1>

            <p class="mt-5 max-w-lg text-base leading-relaxed text-muted">
                No more spreadsheet chaos. Add every company, move it through the stages, and never miss a follow-up.
            </p>

            <div class="mt-8 flex flex-wrap items-center gap-3">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-primary !px-5 !py-3">
                        Go to dashboard
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6" />
                        </svg>
                    </a>
                @else
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-primary !px-5 !py-3">
                            Get started free
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6" />
                            </svg>
                        </a>
                    @endif
                    <a href="{{ route('login') }}" class="btn-ghost !px-5 !py-3 !text-fg">Log in</a>
                @endauth
            </div>
        </div>

        <!-- Product mock-up -->
        <div class="animate-fade-up overflow-hidden rounded-2xl border border-line/10 bg-surface">
            <div class="flex gap-1.5 border-b border-line/10 px-4 py-3">
                <span class="h-2.5 w-2.5 rounded-full bg-rose-500"></span>
                <span class="h-2.5 w-2.5 rounded-full bg-amber-500"></span>
                <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
            </div>

            <div class="p-4">
                <div class="grid grid-cols-3 gap-3">
                    @foreach ([['Applications', '6'], ['Interviews', '2'], ['Offers', '1']] as $tile)
                        <div class="rounded-xl border border-line/10 bg-raised px-3 py-3">
                            <p class="text-xs text-muted">{{ $tile[0] }}</p>
                            <p class="mt-1 font-display text-2xl font-bold">{{ $tile[1] }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 divide-y divide-line/10 overflow-hidden rounded-xl border border-line/10">
                    @foreach ($rows as $row)
                        <div class="flex items-center gap-3 px-3 py-3">
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold">{{ $row[0] }}</p>
                                <p class="truncate text-xs text-muted">{{ $row[1] }}</p>
                            </div>
                            <span class="pill {{ $row[3] }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $row[4] }}"></span>
                                {{ $row[2] }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- How it works -->
    <section class="border-t border-line/10">
        <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6">
            <div class="text-center">
                <h2 class="font-display text-3xl font-bold tracking-tight">From first application to final offer</h2>
                <p class="mt-2 text-sm text-muted">A simple workflow that mirrors your internship search.</p>
            </div>

            <div class="mt-12 grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($steps as $i => $step)
                    <div>
                        <span class="flex h-8 w-8 items-center justify-center rounded-full border border-accent/60 text-sm font-medium text-accent">
                            {{ $i + 1 }}
                        </span>
                        <h3 class="mt-4 font-semibold">{{ $step[0] }}</h3>
                        <p class="mt-1.5 text-sm leading-relaxed text-muted">{{ $step[1] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Call to action -->
    <section class="mx-auto max-w-6xl px-4 pb-16 sm:px-6">
        <div class="rounded-3xl bg-accent px-6 py-12 text-center text-accent-fg">
            <h2 class="font-display text-3xl font-bold tracking-tight">Ready for application season?</h2>
            <p class="mx-auto mt-2 max-w-md text-sm opacity-80">
                Create a free account and add your first application in under a minute.
            </p>

            @auth
                <a href="{{ route('dashboard') }}"
                   class="mt-6 inline-flex items-center gap-2 rounded-xl bg-neutral-950 px-5 py-3 text-sm font-semibold text-white transition hover:bg-neutral-800">
                    Go to dashboard
                </a>
            @elseif (Route::has('register'))
                <a href="{{ route('register') }}"
                   class="mt-6 inline-flex items-center gap-2 rounded-xl bg-neutral-950 px-5 py-3 text-sm font-semibold text-white transition hover:bg-neutral-800">
                    Create your account
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6" />
                    </svg>
                </a>
            @endauth
        </div>
    </section>

    <!-- Footer -->
    <footer class="border-t border-line/10">
        <div class="mx-auto flex max-w-6xl items-center justify-between px-4 py-5 text-xs text-muted sm:px-6">
            <span>InternTrack</span>
            <span>Built with Laravel</span>
        </div>
    </footer>
</body>
</html>