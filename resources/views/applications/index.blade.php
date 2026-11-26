<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="font-display text-3xl font-bold tracking-tight">Applications</h1>
                <p class="mt-1 text-sm text-ink-soft">{{ $applications->count() }} in total</p>
            </div>
            <a href="{{ route('applications.create') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-brand-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-500 focus-visible:ring-offset-2">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" d="M12 5v14M5 12h14" />
                </svg>
                Add application
            </a>
        </div>
    </x-slot>

    @if (session('success'))
        <div class="mb-6 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
            {{ session('success') }}
        </div>
    @endif

    <form method="GET" action="{{ route('applications.index') }}" class="mb-6 flex max-w-md gap-2">
        <input type="search" name="q" value="{{ request('q') }}"
               placeholder="Search company or position"
               class="block w-full rounded-xl border-gray-300 text-sm shadow-sm focus:border-brand-500 focus:ring-brand-500">
        <button type="submit"
                class="rounded-xl bg-white px-4 py-2 text-sm font-semibold ring-1 ring-gray-300 hover:bg-gray-50">
            Search
        </button>
        @if (request('q'))
            <a href="{{ route('applications.index') }}"
               class="self-center text-sm font-medium text-ink-soft hover:text-ink">Clear</a>
        @endif
    </form>

    @php
        $columns = [
            'applied' => ['label' => 'Applied', 'dot' => 'bg-blue-500'],
            'interview' => ['label' => 'Interview', 'dot' => 'bg-amber-500'],
            'offer' => ['label' => 'Offer', 'dot' => 'bg-emerald-500'],
            'rejected' => ['label' => 'Rejected', 'dot' => 'bg-rose-500'],
        ];
        $grouped = $applications->groupBy('status');
    @endphp

    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
        @foreach ($columns as $key => $column)
            @php $items = $grouped->get($key, collect()); @endphp

            <section class="rounded-2xl bg-gray-100/70 p-3">
                <div class="mb-3 flex items-center justify-between px-2 pt-1">
                    <div class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-full {{ $column['dot'] }}"></span>
                        <h2 class="font-display text-base font-bold">{{ $column['label'] }}</h2>
                    </div>
                    <span class="rounded-full bg-white px-2.5 py-0.5 text-xs font-semibold text-ink-soft">
                        {{ $items->count() }}
                    </span>
                </div>

                <div class="space-y-3">
                    @forelse ($items as $application)
                        <article class="rounded-xl bg-white p-4 shadow-sm ring-1 ring-gray-200/70">
                            <h3 class="font-semibold leading-snug">{{ $application->company }}</h3>
                            <p class="mt-0.5 text-sm text-ink-soft">{{ $application->position }}</p>

                            @if ($application->location)
                                <p class="mt-2 text-xs text-ink-soft">{{ $application->location }}</p>
                            @endif

                            <dl class="mt-3 space-y-1 text-xs text-ink-soft">
                                <div class="flex justify-between">
                                    <dt>Applied</dt>
                                    <dd class="font-medium text-ink">{{ $application->applied_date->format('d M Y') }}</dd>
                                </div>
                                @if ($application->interview_date)
                                    <div class="flex justify-between">
                                        <dt>Interview</dt>
                                        <dd class="font-medium text-ink">{{ $application->interview_date->format('d M Y') }}</dd>
                                    </div>
                                @endif
                                @if ($application->follow_up_date)
                                    @php
                                        $overdue = in_array($application->status, ['applied', 'interview'])
                                            && $application->follow_up_date->lt(today());
                                    @endphp
                                    <div class="flex justify-between">
                                        <dt>Follow up</dt>
                                        <dd class="font-medium {{ $overdue ? 'text-rose-600' : 'text-ink' }}">
                                            {{ $application->follow_up_date->format('d M Y') }}
                                        </dd>
                                    </div>
                                @endif
                            </dl>

                            <form action="{{ route('applications.status', $application) }}" method="POST"
                                  class="mt-4 flex items-center justify-between gap-3">
                                @csrf
                                @method('PATCH')
                                <label for="status-{{ $application->id }}" class="text-xs text-ink-soft">Move to</label>
                                <select id="status-{{ $application->id }}" name="status"
                                        onchange="this.form.submit()"
                                        class="rounded-lg border-gray-200 py-1.5 pl-3 pr-8 text-xs font-medium focus:border-brand-500 focus:ring-brand-500">
                                    @foreach ($columns as $optionKey => $option)
                                        <option value="{{ $optionKey }}" @selected($application->status === $optionKey)>
                                            {{ $option['label'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </form>

                            <div class="mt-4 flex items-center gap-4 border-t border-gray-100 pt-3 text-sm">
                                <a href="{{ route('applications.edit', $application) }}"
                                   class="font-medium text-brand-600 hover:text-brand-700">Edit</a>

                                <form action="{{ route('applications.destroy', $application) }}" method="POST"
                                      onsubmit="return confirm('Delete this application?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-medium text-rose-600 hover:text-rose-700">Delete</button>
                                </form>
                            </div>
                        </article>
                    @empty
                        <p class="rounded-xl border border-dashed border-gray-300 px-4 py-8 text-center text-sm text-ink-soft">
                            Nothing here yet
                        </p>
                    @endforelse
                </div>
            </section>
        @endforeach
    </div>
</x-app-layout>