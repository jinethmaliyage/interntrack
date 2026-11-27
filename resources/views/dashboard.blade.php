<x-app-layout>
    <x-slot name="header">
        <h1 class="font-display text-3xl font-bold tracking-tight">
            Welcome back, {{ explode(' ', Auth::user()->name)[0] }}
        </h1>
        <p class="mt-1 text-sm text-muted">Track your internship search in one place.</p>
    </x-slot>

    @php
        $stages = [
            'applied' => ['label' => 'Applied', 'dot' => 'bg-sky-400', 'pill' => 'pill-applied'],
            'interview' => ['label' => 'Interview', 'dot' => 'bg-amber-500', 'pill' => 'pill-interview'],
            'offer' => ['label' => 'Offer', 'dot' => 'bg-emerald-500', 'pill' => 'pill-offer'],
            'rejected' => ['label' => 'Rejected', 'dot' => 'bg-rose-500', 'pill' => 'pill-rejected'],
        ];
        $pct = fn ($n) => $total > 0 ? round($n / $total * 100) : 0;
    @endphp

    <!-- Stage counts -->
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach ($stages as $key => $stage)
            <a href="{{ route('applications.index') }}" class="card transition hover:border-line/25">
                <span class="pill {{ $stage['pill'] }}">
                    <span class="h-1.5 w-1.5 rounded-full {{ $stage['dot'] }}"></span>
                    {{ $stage['label'] }}
                </span>
                <p class="mt-4 font-display text-4xl font-bold">{{ $counts[$key] }}</p>
                <p class="mt-1 text-sm text-muted">{{ $pct($counts[$key]) }}% of total</p>
            </a>
        @endforeach
    </div>

    <div class="mt-4 grid gap-4 lg:grid-cols-[1.1fr_1fr]">

        <!-- Pipeline -->
        <section class="card">
            <h2 class="font-display text-lg font-bold">Your pipeline</h2>
            <p class="mt-1 text-sm text-muted">Where every application stands</p>

            @if ($total > 0)
                <div class="mt-6 flex h-2.5 gap-1 overflow-hidden rounded-full">
                    @foreach ($stages as $key => $stage)
                        @if ($counts[$key] > 0)
                            <div class="{{ $stage['dot'] }}"
                                 style="width: {{ $counts[$key] / $total * 100 }}%"
                                 title="{{ $stage['label'] }}: {{ $counts[$key] }}"></div>
                        @endif
                    @endforeach
                </div>

                <div class="mt-5 flex flex-wrap gap-x-6 gap-y-2 text-sm text-muted">
                    @foreach ($stages as $key => $stage)
                        <div class="flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full {{ $stage['dot'] }}"></span>
                            {{ $stage['label'] }}
                            <span class="font-semibold text-fg">{{ $pct($counts[$key]) }}%</span>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="mt-6 rounded-xl border border-dashed border-line/20 px-4 py-8 text-center text-sm text-muted">
                    Add your first application and your pipeline will appear here.
                </div>
            @endif
        </section>

        <!-- Upcoming interviews -->
        <section class="card">
            <h2 class="font-display text-lg font-bold">Upcoming interviews</h2>

            <ul class="mt-3 divide-y divide-line/10">
                @forelse ($upcoming as $application)
                    <li class="flex items-center gap-3 py-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-line/10 bg-raised text-sm font-semibold">
                            {{ strtoupper(substr($application->company, 0, 1)) }}
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold">{{ $application->company }}</p>
                            <p class="truncate text-xs text-muted">{{ $application->position }}</p>
                        </div>
                        <div class="shrink-0 text-right">
                            <span class="pill pill-interview">{{ $application->interview_date->format('j M') }}</span>
                            <p class="mt-1 text-xs text-muted">{{ $application->interview_date->diffForHumans() }}</p>
                        </div>
                    </li>
                @empty
                    <li class="py-3 text-sm text-muted">
                        No interviews scheduled. Add an interview date to an application and it will show up here.
                    </li>
                @endforelse
            </ul>
        </section>

        <!-- Follow-ups due -->
        <section class="card">
            <h2 class="font-display text-lg font-bold">Follow-ups due</h2>
            <p class="mt-1 text-sm text-muted">Within the next 7 days</p>

            <ul class="mt-3 divide-y divide-line/10">
                @forelse ($followUps as $application)
                    @php $days = (int) today()->diffInDays($application->follow_up_date, false); @endphp
                    <li class="flex items-center gap-3 py-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg border border-line/10 bg-raised text-sm font-semibold">
                            {{ strtoupper(substr($application->company, 0, 1)) }}
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold">{{ $application->company }}</p>
                            <p class="truncate text-xs text-muted">{{ $application->position }}</p>
                        </div>

                        @if ($days < 0)
                            <span class="pill pill-rejected">Overdue {{ abs($days) }} {{ abs($days) === 1 ? 'day' : 'days' }}</span>
                        @elseif ($days === 0)
                            <span class="pill pill-interview">Due today</span>
                        @else
                            <span class="pill bg-raised text-muted">In {{ $days }} {{ $days === 1 ? 'day' : 'days' }}</span>
                        @endif

                        <a href="{{ route('applications.edit', $application) }}"
                           class="text-sm font-medium text-accent hover:underline">Open</a>
                    </li>
                @empty
                    <li class="py-3 text-sm text-muted">
                        Nothing to follow up on right now. Set a follow-up date on an application and it will appear here.
                    </li>
                @endforelse
            </ul>
        </section>

        <!-- Call to action -->
        <section class="flex flex-col justify-between rounded-2xl border border-accent/30 bg-accent/10 p-5">
            <div>
                @if ($total > 0)
                    <h2 class="font-display text-lg font-bold">You're on track</h2>
                    <p class="mt-1 text-sm text-muted">Keep applying and follow up within a week.</p>
                @else
                    <h2 class="font-display text-lg font-bold">Start your search</h2>
                    <p class="mt-1 text-sm text-muted">Add your first application to see your pipeline here.</p>
                @endif
            </div>
            <a href="{{ route('applications.create') }}" class="btn-primary mt-8 self-start">
                Add application
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14M13 6l6 6-6 6" />
                </svg>
            </a>
        </section>
    </div>
</x-app-layout>