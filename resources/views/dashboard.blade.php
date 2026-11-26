<x-app-layout>
    <x-slot name="header">
        <h1 class="font-display text-3xl font-bold tracking-tight">
            Welcome back, {{ explode(' ', Auth::user()->name)[0] }}
        </h1>
        <p class="mt-1 text-sm text-ink-soft">
            You are tracking {{ $total }} {{ $total === 1 ? 'application' : 'applications' }}.
        </p>
    </x-slot>

    @php
        $stages = [
            'applied' => ['label' => 'Applied', 'dot' => 'bg-blue-500'],
            'interview' => ['label' => 'Interview', 'dot' => 'bg-amber-500'],
            'offer' => ['label' => 'Offer', 'dot' => 'bg-emerald-500'],
            'rejected' => ['label' => 'Rejected', 'dot' => 'bg-rose-500'],
        ];
    @endphp

    <!-- Stage counts -->
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach ($stages as $key => $stage)
            <a href="{{ route('applications.index') }}"
               class="rounded-2xl bg-white p-5 shadow-sm ring-1 ring-gray-200/70 transition hover:ring-brand-200">
                <div class="flex items-center gap-2 text-sm font-medium text-ink-soft">
                    <span class="h-2.5 w-2.5 rounded-full {{ $stage['dot'] }}"></span>
                    {{ $stage['label'] }}
                </div>
                <p class="mt-3 font-display text-4xl font-bold">{{ $counts[$key] }}</p>
            </a>
        @endforeach
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">

        <!-- Pipeline bar -->
        <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-200/70 lg:col-span-2">
            <h2 class="font-display text-lg font-bold">Your pipeline</h2>
            <p class="mt-1 text-sm text-ink-soft">Where all your applications stand right now.</p>

            @if ($total > 0)
                <div class="mt-6 flex h-4 overflow-hidden rounded-full bg-gray-100">
                    @foreach ($stages as $key => $stage)
                        @if ($counts[$key] > 0)
                            <div class="{{ $stage['dot'] }}"
                                 style="width: {{ $counts[$key] / $total * 100 }}%"
                                 title="{{ $stage['label'] }}: {{ $counts[$key] }}"></div>
                        @endif
                    @endforeach
                </div>

                <div class="mt-4 flex flex-wrap gap-x-6 gap-y-2 text-sm text-ink-soft">
                    @foreach ($stages as $key => $stage)
                        <div class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 rounded-full {{ $stage['dot'] }}"></span>
                            {{ $stage['label'] }}
                            <span class="font-semibold text-ink">{{ round($counts[$key] / $total * 100) }}%</span>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="mt-6 rounded-xl border border-dashed border-gray-300 px-4 py-8 text-center text-sm text-ink-soft">
                    Add your first application and your pipeline will appear here.
                    <a href="{{ route('applications.create') }}" class="font-medium text-brand-600 hover:text-brand-700">Add application</a>
                </div>
            @endif
        </section>

        <!-- Upcoming interviews -->
        <section class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-200/70">
            <h2 class="font-display text-lg font-bold">Upcoming interviews</h2>

            <ul class="mt-4 space-y-4">
                @forelse ($upcoming as $application)
                    <li class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="truncate font-semibold">{{ $application->company }}</p>
                            <p class="truncate text-sm text-ink-soft">{{ $application->position }}</p>
                        </div>
                        <div class="shrink-0 text-right">
                            <p class="text-sm font-medium">{{ $application->interview_date->format('d M') }}</p>
                            <p class="text-xs text-ink-soft">{{ $application->interview_date->diffForHumans() }}</p>
                        </div>
                    </li>
                @empty
                    <li class="text-sm text-ink-soft">
                        No interviews scheduled. Add an interview date to an application and it will show up here.
                    </li>
                @endforelse
            </ul>
        </section>
    </div>

    <!-- Follow-ups due -->
    <section class="mt-6 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-gray-200/70">
        <h2 class="font-display text-lg font-bold">Follow-ups due</h2>
        <p class="mt-1 text-sm text-ink-soft">Applications to follow up on within the next 7 days.</p>

        <ul class="mt-4 divide-y divide-gray-100">
            @forelse ($followUps as $application)
                @php
                    $days = (int) today()->diffInDays($application->follow_up_date, false);
                @endphp
                <li class="flex items-center justify-between gap-4 py-3">
                    <div class="min-w-0">
                        <p class="truncate font-semibold">{{ $application->company }}</p>
                        <p class="truncate text-sm text-ink-soft">{{ $application->position }}</p>
                    </div>

                    <div class="flex shrink-0 items-center gap-4">
                        @if ($days < 0)
                            <span class="rounded-full bg-rose-50 px-3 py-1 text-xs font-semibold text-rose-700">
                                Overdue by {{ abs($days) }} {{ abs($days) === 1 ? 'day' : 'days' }}
                            </span>
                        @elseif ($days === 0)
                            <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-semibold text-amber-700">Due today</span>
                        @else
                            <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold text-ink-soft">
                                In {{ $days }} {{ $days === 1 ? 'day' : 'days' }}
                            </span>
                        @endif

                        <a href="{{ route('applications.edit', $application) }}"
                           class="text-sm font-medium text-brand-600 hover:text-brand-700">Open</a>
                    </div>
                </li>
            @empty
                <li class="py-3 text-sm text-ink-soft">
                    Nothing to follow up on right now. Set a follow-up date on an application and it will appear here.
                </li>
            @endforelse
        </ul>
    </section>
</x-app-layout>