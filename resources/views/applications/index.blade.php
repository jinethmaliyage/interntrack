<x-app-layout>
    @php
        $stages = [
            'applied' => ['label' => 'Applied', 'dot' => 'bg-sky-400', 'pill' => 'pill-applied'],
            'interview' => ['label' => 'Interview', 'dot' => 'bg-amber-500', 'pill' => 'pill-interview'],
            'offer' => ['label' => 'Offer', 'dot' => 'bg-emerald-500', 'pill' => 'pill-offer'],
            'rejected' => ['label' => 'Rejected', 'dot' => 'bg-rose-500', 'pill' => 'pill-rejected'],
        ];
        $grouped = $applications->groupBy('status');
        $overdue = $applications->filter(fn ($a) => $a->follow_up_date
            && in_array($a->status, ['applied', 'interview'])
            && $a->follow_up_date->lt(today()))->count();
    @endphp

    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="font-display text-3xl font-bold tracking-tight">Applications</h1>
                <p class="mt-1 text-sm text-muted">
                    {{ $applications->count() }} in total
                    @if ($overdue > 0)
                        <span class="text-rose-300">· {{ $overdue }} follow-up{{ $overdue === 1 ? '' : 's' }} overdue</span>
                    @endif
                    @if (request('q'))
                        · results for "{{ request('q') }}"
                        <a href="{{ route('applications.index') }}" class="text-accent hover:underline">Clear</a>
                    @endif
                </p>
            </div>

            <div class="flex items-center gap-2">
                <form method="GET" action="{{ route('applications.index') }}" class="relative sm:hidden">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="7" />
                        <path stroke-linecap="round" d="M20 20l-3.5-3.5" />
                    </svg>
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Search" class="input w-40 rounded-lg py-2 pl-9">
                </form>

                <a href="{{ route('applications.create') }}" class="btn-primary whitespace-nowrap">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" d="M12 5v14M5 12h14" />
                    </svg>
                    Add application
                </a>
            </div>
        </div>
    </x-slot>

    @if (session('success'))
        <div x-data="{ show: true }" x-show="show"
             class="mb-4 flex items-center justify-between gap-3 rounded-xl border border-accent/30 bg-accent/10 px-4 py-2.5 text-sm text-accent">
            <span class="flex items-center gap-2">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                {{ session('success') }}
            </span>
            <button type="button" @click="show = false" aria-label="Dismiss" class="opacity-70 transition hover:opacity-100">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" />
                </svg>
            </button>
        </div>
    @endif

    <div class="grid gap-3 md:grid-cols-2 xl:grid-cols-4">
        @foreach ($stages as $key => $stage)
            @php $items = $grouped->get($key, collect()); @endphp

            <section class="rounded-2xl border border-line/10 bg-surface p-2">
                <div class="flex items-center justify-between px-2 py-1.5">
                    <span class="pill {{ $stage['pill'] }}">
                        <span class="h-1.5 w-1.5 rounded-full {{ $stage['dot'] }}"></span>
                        {{ $stage['label'] }}
                    </span>
                    <span class="text-xs text-muted">{{ $items->count() }}</span>
                </div>

                <div class="space-y-2">
                    @forelse ($items as $application)
                        @php
                            $followUp = null;
                            if ($application->follow_up_date) {
                                $active = in_array($application->status, ['applied', 'interview']);
                                $days = (int) today()->diffInDays($application->follow_up_date, false);

                                if ($active && $days < 0) {
                                    $followUp = ['text' => 'Overdue', 'class' => 'pill-rejected'];
                                } elseif ($active && $days === 0) {
                                    $followUp = ['text' => 'Today', 'class' => 'pill-interview'];
                                } else {
                                    $followUp = ['text' => $application->follow_up_date->format('j M'), 'class' => 'bg-surface text-muted'];
                                }
                            }
                        @endphp

                        <article class="relative rounded-xl border border-line/10 bg-raised px-2.5 py-2"
                                 x-data="{ open: false }"
                                 @click.outside="open = false"
                                 @keydown.escape.window="open = false">

                            <div class="flex items-center gap-2">
                                <span class="flex h-[22px] w-[22px] shrink-0 items-center justify-center rounded-md border border-line/10 bg-surface text-xs font-semibold">
                                    {{ strtoupper(substr($application->company, 0, 1)) }}
                                </span>
                                <h3 class="min-w-0 flex-1 truncate text-sm font-medium">{{ $application->company }}</h3>

                                <button type="button" @click="open = !open"
                                        class="shrink-0 rounded p-0.5 text-muted transition hover:bg-surface hover:text-fg"
                                        aria-label="Options for {{ $application->company }}">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor">
                                        <circle cx="5" cy="12" r="1.6" />
                                        <circle cx="12" cy="12" r="1.6" />
                                        <circle cx="19" cy="12" r="1.6" />
                                    </svg>
                                </button>
                            </div>

                            <p class="mt-0.5 truncate pl-[30px] text-xs text-muted">
                                {{ $application->position }}@if ($application->location) · {{ $application->location }}@endif
                            </p>

                            @if ($application->interview_date || $followUp)
                                <div class="mt-1.5 flex flex-wrap gap-1 pl-[30px]">
                                    @if ($application->interview_date)
                                        <span class="chip pill-interview" title="Interview date">
                                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 3v3M16 3v3M4 9h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z" />
                                            </svg>
                                            {{ $application->interview_date->format('j M') }}
                                        </span>
                                    @endif

                                    @if ($followUp)
                                        <span class="chip {{ $followUp['class'] }}" title="Follow-up date">
                                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M18 8a6 6 0 10-12 0c0 7-3 9-3 9h18s-3-2-3-9M13.7 21a2 2 0 01-3.4 0" />
                                            </svg>
                                            {{ $followUp['text'] }}
                                        </span>
                                    @endif
                                </div>
                            @endif

                            <!-- Options menu -->
                            <div x-show="open" x-cloak x-transition.opacity.duration.100ms
                                 class="absolute right-2 top-9 z-20 w-40 rounded-xl border border-line/15 bg-surface p-1 shadow-xl shadow-black/40">

                                <a href="{{ route('applications.edit', $application) }}"
                                   class="flex items-center gap-2 rounded-lg px-2.5 py-1.5 text-sm transition hover:bg-raised">
                                    <svg class="h-3.5 w-3.5 text-muted" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 20h4L19 9a2.8 2.8 0 00-4-4L4 16v4zM13.5 6.5l4 4" />
                                    </svg>
                                    Edit
                                </a>

                                <div class="my-1 h-px bg-line/10"></div>
                                <p class="px-2.5 pb-0.5 pt-1.5 text-xs text-muted">Move to</p>

                                <form method="POST" action="{{ route('applications.status', $application) }}">
                                    @csrf
                                    @method('PATCH')
                                    @foreach ($stages as $optKey => $opt)
                                        <button type="submit" name="status" value="{{ $optKey }}"
                                                class="flex w-full items-center gap-2 rounded-lg px-2.5 py-1.5 text-left text-sm transition hover:bg-raised">
                                            <span class="h-1.5 w-1.5 rounded-full {{ $opt['dot'] }}"></span>
                                            {{ $opt['label'] }}
                                            @if ($application->status === $optKey)
                                                <svg class="ml-auto h-3.5 w-3.5 text-accent" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 12l5 5L20 7" />
                                                </svg>
                                            @endif
                                        </button>
                                    @endforeach
                                </form>

                                <div class="my-1 h-px bg-line/10"></div>

                                <form method="POST" action="{{ route('applications.destroy', $application) }}"
                                      onsubmit="return confirm('Delete this application?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="flex w-full items-center gap-2 rounded-lg px-2.5 py-1.5 text-left text-sm text-rose-400 transition hover:bg-raised">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M10 11v6M14 11v6M5 7l1 13a1 1 0 001 1h10a1 1 0 001-1l1-13M9 7V4h6v3" />
                                        </svg>
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </article>
                    @empty
                        <p class="rounded-xl border border-dashed border-line/20 px-3 py-6 text-center text-xs text-muted">
                            Nothing here yet
                        </p>
                    @endforelse
                </div>
            </section>
        @endforeach
    </div>
</x-app-layout>